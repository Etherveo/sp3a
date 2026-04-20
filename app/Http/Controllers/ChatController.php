<?php

namespace App\Http\Controllers;

use App\Events\MessageDeleted;
use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Events\OperatorInboxUpdated;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    protected int $messagePageSize = 30;

    protected int $spamBurstWindowSeconds = 10;
    protected int $spamBurstMaxMessages = 6;
    protected int $spamBurstLockSeconds = 15;

    protected int $spamDuplicateWindowSeconds = 20;
    protected int $spamDuplicateMaxCount = 3;
    protected int $spamDuplicateLockSeconds = 20;

    protected int $spamCadenceSampleSize = 7; // 7 pesan = 6 interval
    protected float $spamCadenceMinInterval = 0.20;
    protected float $spamCadenceMaxInterval = 0.80;
    protected float $spamCadenceMaxSpread = 0.18;
    protected int $spamCadenceLockSeconds = 25;

    protected function authorizeConversationAccess(Conversation $conversation): void
    {
        $user = Auth::user();

        abort_unless($user, 401);

        $viewerId = (int) ($user->uid ?? $user->id ?? 0);
        $role = (string) ($user->role ?? 'user');

        if (in_array($role, ['operator', 'admin'], true)) {
            return;
        }

        abort_if(
            (int) $conversation->created_by !== $viewerId,
            403,
            'Kamu tidak punya akses ke percakapan ini.'
        );
    }

    protected function authorizeOperatorAccess(): void
    {
        $user = Auth::user();

        abort_unless($user, 401);

        abort_unless(
            in_array((string) ($user->role ?? ''), ['operator', 'admin'], true),
            403,
            'Kamu tidak punya akses ke dashboard operator.'
        );
    }

    protected function authorizeMessageOwnership(Message $message): void
    {
        $user = Auth::user();

        abort_unless($user, 401);

        $viewerId = (int) ($user->uid ?? $user->id ?? 0);

        abort_if(
            (int) $message->sender_id !== $viewerId,
            403,
            'Kamu tidak punya akses untuk menghapus pesan ini.'
        );
    }

    protected function getCurrentUserId(): int
    {
        return (int) (Auth::user()->uid ?? Auth::id() ?? 0);
    }

    protected function isSpamProtectionEnabled(): bool
    {
        $user = Auth::user();

        return (string) ($user->role ?? 'user') === 'user';
    }

    protected function spamKeyPrefix(int $chatId): string
    {
        return 'chat_spam:' . $this->getCurrentUserId() . ':' . $chatId;
    }

    protected function throwSpamBlocked(string $message, int $retryAfter): never
    {
        throw new HttpResponseException(
            response()->json([
                'status' => 'blocked',
                'code' => 'spam_detected',
                'message' => $message,
                'retry_after' => $retryAfter,
            ], 429)
        );
    }

    protected function lockSpamSender(int $chatId, int $seconds, string $message): never
    {
        $prefix = $this->spamKeyPrefix($chatId);
        $lockUntil = microtime(true) + $seconds;

        Cache::put($prefix . ':lock_until', $lockUntil, now()->addSeconds($seconds + 5));
        Cache::forget($prefix . ':timeline');

        $retryAfter = max(1, (int) ceil($seconds));

        $this->throwSpamBlocked($message, $retryAfter);
    }

    protected function normalizeSpamMessage(string $message): string
    {
        $message = mb_strtolower($message, 'UTF-8');
        $message = preg_replace('/\s+/u', ' ', trim($message));

        return $message ?? '';
    }

    protected function enforceAntiSpam(int $chatId, string $message): void
    {
        if (! $this->isSpamProtectionEnabled()) {
            return;
        }

        $prefix = $this->spamKeyPrefix($chatId);
        $now = microtime(true);

        $lockUntil = (float) Cache::get($prefix . ':lock_until', 0);

        if ($lockUntil > $now) {
            $retryAfter = max(1, (int) ceil($lockUntil - $now));

            $this->throwSpamBlocked(
                'Terlalu banyak pesan dalam waktu singkat. Mohon tunggu sebentar.',
                $retryAfter
            );
        }

        // 1) Burst detector
        $timeline = Cache::get($prefix . ':timeline', []);
        $timeline = array_values(array_filter($timeline, fn ($ts) => ($now - (float) $ts) <= 30));
        $timeline[] = $now;

        Cache::put($prefix . ':timeline', $timeline, now()->addSeconds(35));

        $burstCount = count(array_filter(
            $timeline,
            fn ($ts) => ($now - (float) $ts) <= $this->spamBurstWindowSeconds
        ));

        if ($burstCount >= $this->spamBurstMaxMessages) {
            $this->lockSpamSender(
                $chatId,
                $this->spamBurstLockSeconds,
                'Kamu mengirim pesan terlalu cepat. Coba lagi beberapa detik lagi.'
            );
        }

        // 2) Duplicate detector
        $normalized = $this->normalizeSpamMessage($message);
        $dupKey = $prefix . ':dup:' . sha1($normalized);

        $dups = Cache::get($dupKey, []);
        $dups = array_values(array_filter(
            $dups,
            fn ($ts) => ($now - (float) $ts) <= $this->spamDuplicateWindowSeconds
        ));
        $dups[] = $now;

        Cache::put($dupKey, $dups, now()->addSeconds($this->spamDuplicateWindowSeconds + 5));

        if (count($dups) >= $this->spamDuplicateMaxCount) {
            Cache::forget($dupKey);

            $this->lockSpamSender(
                $chatId,
                $this->spamDuplicateLockSeconds,
                'Pesan yang sama dikirim berulang kali terlalu cepat.'
            );
        }

        // 3) Cadence detector
        $sample = array_slice($timeline, -$this->spamCadenceSampleSize);

        if (count($sample) >= $this->spamCadenceSampleSize) {
            $intervals = [];

            for ($i = 1; $i < count($sample); $i++) {
                $intervals[] = (float) $sample[$i] - (float) $sample[$i - 1];
            }

            if (! empty($intervals)) {
                $min = min($intervals);
                $max = max($intervals);

                $allInsideRange = collect($intervals)->every(function ($interval) {
                    return $interval >= $this->spamCadenceMinInterval
                        && $interval <= $this->spamCadenceMaxInterval;
                });

                $spread = $max - $min;

                if ($allInsideRange && $spread <= $this->spamCadenceMaxSpread) {
                    $this->lockSpamSender(
                        $chatId,
                        $this->spamCadenceLockSeconds,
                        'Pola pengiriman pesan terdeteksi terlalu konsisten. Mohon tunggu sebentar.'
                    );
                }
            }
        }
    }

    protected function broadcastOperatorInboxUpdate(Conversation $conversation): void
    {
        $conversation->refresh()->loadMissing(['creator', 'latestMessage']);

        broadcast(new OperatorInboxUpdated($conversation))->toOthers();
    }

    protected function markConversationMessagesAsRead(Conversation $conversation): array
    {
        $currentUserId = $this->getCurrentUserId();

        $unreadMessageIds = Message::query()
            ->where('chat_id', $conversation->chat_id)
            ->where('sender_id', '!=', $currentUserId)
            ->where('is_read', 0)
            ->pluck('mid')
            ->all();

        if (empty($unreadMessageIds)) {
            return [];
        }

        Message::query()
            ->whereIn('mid', $unreadMessageIds)
            ->update(['is_read' => 1]);

        broadcast(new MessageRead(
            (int) $conversation->chat_id,
            $unreadMessageIds,
            $currentUserId
        ))->toOthers();

        $this->broadcastOperatorInboxUpdate($conversation);

        return $unreadMessageIds;
    }

    protected function getPaginatedConversationMessages(int $chatId, ?int $beforeMid = null, ?int $limit = null): array
    {
        $limit = $limit ?? $this->messagePageSize;

        $query = Message::with(['sender', 'replyTo.sender'])
            ->where('chat_id', $chatId);

        if (! is_null($beforeMid)) {
            $query->where('mid', '<', $beforeMid);
        }

        $messages = $query
            ->orderByDesc('mid')
            ->limit($limit + 1)
            ->get();

        $hasMore = $messages->count() > $limit;

        if ($hasMore) {
            $messages = $messages->take($limit);
        }

        $messages = $messages->reverse()->values();

        return [
            'messages' => $messages,
            'has_more' => $hasMore,
            'oldest_mid' => $messages->first()?->mid,
        ];
    }

    protected function getOperatorConversationList()
    {
        return Conversation::query()
            ->join('users', 'conversations.created_by', '=', 'users.uid')
            ->select('conversations.*', 'users.full_name')
            ->with(['latestMessage'])
            ->withCount([
                'messages as unread_messages_count' => function ($query) {
                    $query->whereColumn('messages.sender_id', 'conversations.created_by')
                        ->where('messages.is_read', 0);
                },
            ])
            ->orderByDesc('conversations.updated_at')
            ->get();
    }

    public function index()
    {
        return $this->startChat();
    }

    public function show($chat_id)
    {
        $conversation = Conversation::findOrFail($chat_id);

        $this->authorizeConversationAccess($conversation);
        $this->markConversationMessagesAsRead($conversation);

        $messagePage = $this->getPaginatedConversationMessages((int) $conversation->chat_id);
        $currentUid = $this->getCurrentUserId();

        return view('chat.show', [
            'conversation' => $conversation,
            'messages' => $messagePage['messages'],
            'hasMoreMessages' => $messagePage['has_more'],
            'oldestLoadedMid' => $messagePage['oldest_mid'],
            'currentUid' => $currentUid,
        ]);
    }

    public function olderMessages(Request $request, $chat_id)
    {
        $conversation = Conversation::findOrFail($chat_id);

        $this->authorizeConversationAccess($conversation);

        $beforeMid = $request->integer('before_mid');

        abort_if($beforeMid <= 0, 422, 'Cursor pesan tidak valid.');

        $messagePage = $this->getPaginatedConversationMessages(
            (int) $conversation->chat_id,
            $beforeMid
        );

        return response()->json([
            'status' => 'success',
            'data' => $messagePage,
        ]);
    }

    public function markAsRead($chat_id)
    {
        $conversation = Conversation::findOrFail($chat_id);

        $this->authorizeConversationAccess($conversation);

        $messageIds = $this->markConversationMessagesAsRead($conversation);

        return response()->json([
            'status' => 'success',
            'message_ids' => $messageIds,
        ]);
    }

    public function sendMessage(Request $request, $chat_id)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:4000'],
            'reply_to_mid' => ['nullable', 'integer', 'exists:messages,mid'],
        ]);

        $conversation = Conversation::findOrFail($chat_id);

        $this->authorizeConversationAccess($conversation);

        $this->enforceAntiSpam(
            (int) $conversation->chat_id,
            $request->string('message')->toString()
        );

        $replyTo = null;

        if ($request->filled('reply_to_mid')) {
            $replyTo = Message::where('mid', $request->integer('reply_to_mid'))
                ->where('chat_id', $conversation->chat_id)
                ->firstOrFail();

            abort_if(
                (int) $replyTo->is_delete === 1,
                422,
                'Pesan tujuan reply sudah dihapus.'
            );
        }

        $message = Message::create([
            'chat_id'      => $conversation->chat_id,
            'sender_id'    => $this->getCurrentUserId(),
            'message'      => $request->string('message')->toString(),
            'is_read'      => 0,
            'is_delete'    => 0,
            'reply_to_mid' => $replyTo?->mid,
        ]);

        $conversation->touch();

        $message->load(['sender', 'replyTo.sender']);

        broadcast(new MessageSent($message))->toOthers();
        $this->broadcastOperatorInboxUpdate($conversation);

        return response()->json([
            'status' => 'success',
            'data'   => $message,
        ]);
    }

    public function deleteMessage($mid)
    {
        $message = Message::with(['sender', 'replyTo.sender'])->findOrFail($mid);
        $conversation = Conversation::findOrFail($message->chat_id);

        $this->authorizeConversationAccess($conversation);
        $this->authorizeMessageOwnership($message);

        if ((int) $message->is_delete === 1) {
            return response()->json([
                'status' => 'success',
                'data'   => $message,
            ]);
        }

        $message->update([
            'message'   => '',
            'is_delete' => 1,
        ]);

        $conversation->touch();

        $message->refresh()->load(['sender', 'replyTo.sender']);

        broadcast(new MessageDeleted($message))->toOthers();
        $this->broadcastOperatorInboxUpdate($conversation);

        return response()->json([
            'status' => 'success',
            'data'   => $message,
        ]);
    }

    public function startChat()
    {
        $conversation = Conversation::firstOrCreate([
            'created_by' => $this->getCurrentUserId(),
            'archived' => false,
        ]);

        return redirect()->route('chat.show', $conversation->chat_id);
    }

    public function operatorIndex()
    {
        $this->authorizeOperatorAccess();

        $conversations = $this->getOperatorConversationList();

        return view('chat.operator-show', compact('conversations'));
    }

    public function operatorShow($chat_id)
    {
        $this->authorizeOperatorAccess();

        $activeChat = Conversation::findOrFail($chat_id);

        $this->authorizeConversationAccess($activeChat);
        $this->markConversationMessagesAsRead($activeChat);

        $conversations = $this->getOperatorConversationList();

        $messagePage = $this->getPaginatedConversationMessages((int) $activeChat->chat_id);
        $activeChat->setRelation('messages', $messagePage['messages']);

        $activeUser = User::find($activeChat->created_by);
        $currentUid = $this->getCurrentUserId();

        return view('chat.operator-show', [
            'conversations' => $conversations,
            'activeChat' => $activeChat,
            'activeUser' => $activeUser,
            'messages' => $messagePage['messages'],
            'hasMoreMessages' => $messagePage['has_more'],
            'oldestLoadedMid' => $messagePage['oldest_mid'],
            'currentUid' => $currentUid,
        ]);
    }
}