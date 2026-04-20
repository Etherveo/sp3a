@extends('layouts.chat', ['title' => 'Operator Support Dashboard'])

@section('content')
<style>
    .agri-chat-bg {
        background-color: #022c22;
        background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
    }

    .glass-sidebar {
        background: rgba(6, 78, 59, 0.4);
        backdrop-filter: blur(10px);
    }

    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(16, 185, 129, 0.35);
        border-radius: 999px;
    }
</style>

<div
    id="operator-inbox-app"
    class="flex h-screen overflow-hidden agri-chat-bg text-slate-200"
    data-active-chat-id="{{ isset($activeChat) ? (int) $activeChat->chat_id : '' }}"
>
    <aside class="{{ isset($activeChat) ? 'hidden md:flex' : 'flex' }} w-full md:w-[380px] shrink-0 flex-col border-r border-emerald-800/50 glass-sidebar">
        <div class="border-b border-emerald-800/50 px-6 py-5 bg-emerald-900/40">
            <div class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-400">
                Tiket Masuk
            </div>
            <p class="mt-1 text-xs text-emerald-100/50">
                Pilih petani untuk dibantu
            </p>
        </div>

        <div id="operator-sidebar-list" class="flex-1 overflow-y-auto custom-scrollbar">
            @forelse ($conversations as $conv)
                @php
                    $lastMessage = $conv->latestMessage;
                    $lastPreview = 'Belum ada pesan';
                    $latestTime = '';

                    if ($lastMessage) {
                        $lastPreview = ((int) $lastMessage->is_delete === 1)
                            ? 'Pesan ini telah dihapus'
                            : $lastMessage->message;

                        $latestTime = optional($lastMessage->created_at)->format('H.i') ?? '';
                    }

                    $isActive = isset($activeChat) && (int) $activeChat->chat_id === (int) $conv->chat_id;
                    $unreadCount = (int) ($conv->unread_messages_count ?? 0);
                @endphp

                <a
                    href="{{ route('operator.chat.show', $conv->chat_id) }}"
                    data-conversation-item
                    data-chat-id="{{ $conv->chat_id }}"
                    class="block border-b border-emerald-800/30 px-6 py-4 transition-all hover:bg-emerald-800/30 {{ $isActive ? 'bg-emerald-500/20 border-l-4 border-l-emerald-500 shadow-inner' : '' }}"
                >
                    <div class="flex justify-between items-start gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-white truncate mr-2">
                                {{ $conv->full_name }}
                            </div>
                            <div class="mt-1 truncate text-sm {{ $isActive ? 'text-emerald-100' : 'text-slate-400' }}">
                                {{ $lastPreview }}
                            </div>
                        </div>

                        <div class="flex flex-col items-end gap-1 shrink-0">
                            @if ($latestTime !== '')
                                <span class="text-[10px] text-emerald-400/80 font-mono">
                                    {{ $latestTime }}
                                </span>
                            @endif

                            @if ($unreadCount > 0)
                                <span class="min-w-[22px] rounded-full bg-emerald-500 px-2 py-0.5 text-center text-[10px] font-bold text-emerald-950">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div id="operator-empty-state" class="px-6 py-10 text-center">
                    <div class="inline-block p-4 rounded-full bg-emerald-900/30 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2-2 0 00-2-2H6a2-2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2-2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <p class="text-sm text-slate-500 italic">Belum ada percakapan masuk.</p>
                </div>
            @endforelse
        </div>
    </aside>

    <main class="{{ isset($activeChat) ? 'flex' : 'hidden md:flex' }} min-w-0 flex-1 flex-col bg-stone-950/80">
        @if (isset($activeChat))
            <div
                id="chat-room-app"
                class="flex min-h-0 flex-1 flex-col"
                data-chat-id="{{ $activeChat->chat_id }}"
                data-current-user-id="{{ (int) $currentUid }}"
                data-send-url="{{ route('chat.send', $activeChat->chat_id) }}"
                data-delete-url-template="{{ route('chat.message.delete', ['mid' => '__MID__']) }}"
                data-load-older-url="{{ route('chat.messages.older', $activeChat->chat_id) }}"
                data-read-url="{{ route('chat.read', $activeChat->chat_id) }}"
                data-oldest-loaded-mid="{{ $oldestLoadedMid ?? '' }}"
                data-has-more-messages="{{ $hasMoreMessages ? 1 : 0 }}"
            >
                <div class="flex items-center justify-between border-b border-emerald-800/50 bg-emerald-900/60 px-5 py-3 shadow-md">
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('operator.chat.index') }}" class="md:hidden p-2 -ml-2 text-emerald-400 hover:text-white transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>

                        <div class="h-10 w-10 shrink-0 rounded-full bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400 font-bold">
                            {{ substr($activeUser->full_name ?? 'P', 0, 1) }}
                        </div>

                        <div class="min-w-0">
                            <div class="truncate text-white font-bold text-sm md:text-base">
                                {{ $activeUser->full_name ?? 'Pengguna' }}
                            </div>
                            <div class="truncate text-[11px] uppercase tracking-wider text-emerald-400/70 font-medium">
                                {{ $activeUser->nama_kelompok_tani ?? 'Petani Mandiri' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-4 pt-4 md:px-8">
                    <button
                        type="button"
                        id="load-older-btn"
                        class="{{ $hasMoreMessages ? '' : 'hidden' }} w-full rounded-xl border border-emerald-700/40 bg-emerald-950/40 px-4 py-2 text-sm font-medium text-emerald-200 transition hover:bg-emerald-900/40"
                    >
                        Muat pesan sebelumnya
                    </button>
                </div>

                <div id="chat-box" class="flex-1 overflow-y-auto px-4 md:px-8 py-6 space-y-4 custom-scrollbar">
                    @foreach ($activeChat->messages as $message)
                        @include('chat.partials.message-bubble', [
                            'message' => $message,
                            'currentUid' => $currentUid,
                        ])
                    @endforeach
                </div>

                <div class="border-t border-emerald-800/50 bg-emerald-900/40 px-4 py-4 md:px-6 md:py-5">
                    <div
                        id="reply-preview-box"
                        class="mb-3 hidden rounded-xl border border-emerald-500/30 bg-emerald-950/80 px-4 py-2"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div id="reply-preview-author" class="text-xs font-semibold text-emerald-300 uppercase tracking-wider"></div>
                                <p id="reply-preview-text" class="mt-1 truncate text-sm text-slate-300"></p>
                            </div>

                            <button
                                type="button"
                                id="clear-reply-btn"
                                class="shrink-0 text-sm text-slate-400 hover:text-white"
                            >
                                Batal
                            </button>
                        </div>
                    </div>

                    <form id="chat-form" class="flex gap-3">
                        <input type="hidden" id="reply-to-mid" name="reply_to_mid">

                        <input
                            type="text"
                            id="message-input"
                            autocomplete="off"
                            placeholder="Ketik pesan balasan..."
                            class="flex-1 rounded-2xl border border-emerald-700/50 bg-emerald-950/40 px-5 py-4 text-white placeholder:text-emerald-100/20 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/30 transition-all shadow-inner"
                        >

                        <button
                            type="submit"
                            class="rounded-2xl bg-emerald-500 px-6 py-4 font-bold text-emerald-950 transition hover:bg-emerald-400 shadow-lg shadow-emerald-900/40"
                        >
                            Kirim Balasan
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="flex flex-1 items-center justify-center px-6">
                <div class="text-center max-w-md">
                    <div class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-emerald-500/10 border border-emerald-500/20 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-emerald-500/70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-3">Pusat Bantuan Alsintan</h2>
                    <p class="text-lg text-slate-400 leading-relaxed">
                        Pilih salah satu tiket di sebelah kiri untuk mulai melayani kendala petani.
                    </p>
                </div>
            </div>
        @endif
    </main>
</div>
@endsection