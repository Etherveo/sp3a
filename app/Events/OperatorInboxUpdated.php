<?php

namespace App\Events;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OperatorInboxUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $conversation;

    public function __construct(Conversation $conversation)
    {
        $conversation->loadMissing(['creator', 'latestMessage']);

        $latestMessage = $conversation->latestMessage;

        $this->conversation = [
            'chat_id' => (int) $conversation->chat_id,
            'full_name' => $conversation->creator?->full_name ?? 'Pengguna',
            'latest_preview' => $latestMessage
                ? ((int) $latestMessage->is_delete === 1 ? 'Pesan ini telah dihapus' : $latestMessage->message)
                : 'Belum ada pesan',
            'latest_time' => $latestMessage?->created_at?->format('H.i') ?? '',
            'unread_messages_count' => Message::query()
                ->where('chat_id', $conversation->chat_id)
                ->where('sender_id', $conversation->created_by)
                ->where('is_read', 0)
                ->count(),
        ];
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('operators.inbox'),
        ];
    }
}