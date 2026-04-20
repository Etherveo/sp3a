@php
    $isOwn = (int) $message->sender_id === (int) $currentUid;
    $isDeleted = (int) $message->is_delete === 1;
    $isRead = (int) $message->is_read === 1;
    $senderName = $isOwn ? 'Anda' : ($message->sender->full_name ?? 'Lawan bicara');

    $reply = $message->replyTo;
    $hasReply = ! is_null($reply);
    $replyDeleted = $hasReply && (int) $reply->is_delete === 1;

    $showReplyPreview = ! $isDeleted && $hasReply && ! $replyDeleted;

    $replySenderName = $showReplyPreview
        ? (((int) $reply->sender_id === (int) $currentUid) ? 'Anda' : ($reply->sender->full_name ?? 'Lawan bicara'))
        : null;

    $replyPreviewText = $showReplyPreview
        ? \Illuminate\Support\Str::limit($reply->message, 190)
        : null;

    $createdAtIso = optional($message->created_at)?->toIso8601String();
    $createdAtTime = optional($message->created_at)?->format('H.i');

    $messageText = $isDeleted ? 'Pesan ini telah dihapus' : $message->message;
    $isExpandable = ! $isDeleted && mb_strlen($message->message ?? '') > 760;
    $collapsedText = $isExpandable
        ? mb_substr($message->message, 0, 760) . '…'
        : $messageText;
@endphp

<div
    id="message-{{ $message->mid }}"
    class="message-row mb-4 flex {{ $isOwn ? 'justify-end' : 'justify-start' }}"
    data-message-row
    data-message-id="{{ $message->mid }}"
    data-sender-id="{{ $message->sender_id }}"
    data-is-own="{{ $isOwn ? 1 : 0 }}"
    data-is-read="{{ $isRead ? 1 : 0 }}"
    data-deleted="{{ $isDeleted ? 1 : 0 }}"
    data-replyable="{{ $isDeleted ? 0 : 1 }}"
    data-message-author="{{ $senderName }}"
    data-message-text-raw="{{ $isDeleted ? '' : e($message->message) }}"
    data-message-created-at="{{ $createdAtIso }}"
>
    <div class="max-w-[82%] sm:max-w-[75%]">
        <div class="message-bubble rounded-2xl px-4 py-3 shadow {{ $isOwn ? 'bg-cyan-600 text-white' : 'bg-slate-700 text-white' }}">
            @if ($showReplyPreview)
                <div class="mb-2" data-reply-preview-wrapper>
                    <button
                        type="button"
                        class="block w-full rounded-xl border-l-4 border-white/50 bg-black/20 px-3 py-2 text-left text-sm transition hover:bg-black/30"
                        data-reply-preview
                        data-reply-to-mid="{{ $reply->mid }}"
                    >
                        <div class="mb-1 font-semibold text-white/90">
                            {{ $replySenderName }}
                        </div>
                        <p data-reply-preview-text class="opacity-90">
                            {{ $replyPreviewText }}
                        </p>
                    </button>
                </div>
            @endif

            <div class="space-y-2">
                <div data-message-body>
                    <span data-message-body-short class="{{ $isDeleted ? 'italic opacity-70' : '' }}">
                        {{ $collapsedText }}
                    </span>

                    @if ($isExpandable)
                        <span data-message-body-full class="hidden">
                            {{ $message->message }}
                        </span>
                    @endif
                </div>

                @if ($isExpandable)
                    <div>
                        <button
                            type="button"
                            class="message-expand-btn text-xs font-semibold text-emerald-300 hover:text-emerald-200"
                            data-expand-state="collapsed"
                        >
                            Baca selengkapnya
                        </button>
                    </div>
                @endif

                <div class="flex items-center justify-end gap-2 text-[11px] text-white/55">
                    @if ($isOwn)
                        <span
                            data-message-read-status
                            class="{{ $isRead ? 'text-yellow-200 drop-shadow-[0_0_6px_rgba(253,224,71,0.45)]' : 'text-white/55' }}"
                        >
                            ✓✓
                        </span>
                    @endif

                    <span data-message-time>{{ $createdAtTime }}</span>
                </div>
            </div>
        </div>

        @if (! $isDeleted)
            <div class="mt-1 flex {{ $isOwn ? 'justify-end' : 'justify-start' }} gap-3 px-1">
                <button
                    type="button"
                    class="reply-message-btn text-xs text-cyan-300 hover:text-cyan-200"
                    data-reply-mid="{{ $message->mid }}"
                >
                    Balas
                </button>

                @if ($isOwn)
                    <button
                        type="button"
                        class="delete-message-btn text-xs text-red-300 hover:text-red-200"
                        data-mid="{{ $message->mid }}"
                    >
                        Hapus
                    </button>
                @endif
            </div>
        @endif
    </div>
</div>