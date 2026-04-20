@extends('layouts.chat', ['title' => 'Help Center Chat'])

@section('content')
<style>
    .agri-gradient-bg {
        background:
            radial-gradient(circle at top left, rgba(16, 185, 129, 0.08), transparent 40%),
            linear-gradient(180deg, #022c22 0%, #052e16 100%);
        background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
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
    id="chat-room-app"
    class="flex h-screen flex-col agri-gradient-bg text-slate-200"
    data-chat-id="{{ $conversation->chat_id }}"
    data-current-user-id="{{ (int) $currentUid }}"
    data-send-url="{{ route('chat.send', $conversation->chat_id) }}"
    data-delete-url-template="{{ route('chat.message.delete', ['mid' => '__MID__']) }}"
    data-load-older-url="{{ route('chat.messages.older', $conversation->chat_id) }}"
    data-read-url="{{ route('chat.read', $conversation->chat_id) }}"
    data-oldest-loaded-mid="{{ $oldestLoadedMid ?? '' }}"
    data-has-more-messages="{{ $hasMoreMessages ? 1 : 0 }}"
>
    <div class="flex items-center justify-between border-b border-emerald-800/50 bg-emerald-900/40 px-5 py-4 shadow-lg backdrop-blur-md">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-emerald-500/20 rounded-xl border border-emerald-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <h1 class="text-sm font-bold uppercase tracking-[0.15em] text-white">
                    Alsintan <span class="text-emerald-400">Support</span>
                </h1>
                <div class="flex items-center gap-1.5">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <p class="text-[11px] font-medium text-emerald-100/60 uppercase">Operator Siaga</p>
                </div>
            </div>
        </div>

        <a href="/" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-semibold text-emerald-100 transition-all border border-white/10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="hidden sm:inline">Kembali</span>
        </a>
    </div>

    <div class="px-4 pt-4 sm:px-8">
        <button
            type="button"
            id="load-older-btn"
            class="{{ $hasMoreMessages ? '' : 'hidden' }} w-full rounded-xl border border-emerald-700/40 bg-emerald-950/40 px-4 py-2 text-sm font-medium text-emerald-200 transition hover:bg-emerald-900/40"
        >
            Muat pesan sebelumnya
        </button>
    </div>

    <div id="chat-box" class="flex-1 overflow-y-auto px-4 py-6 sm:px-8 space-y-4 custom-scrollbar bg-black/10">
        @foreach ($messages as $message)
            @include('chat.partials.message-bubble', [
                'message' => $message,
                'currentUid' => $currentUid,
            ])
        @endforeach
    </div>

    <div class="p-4 sm:p-6 bg-emerald-900/20 border-t border-emerald-800/30">
        <div class="max-w-4xl mx-auto">
            <div
                id="reply-preview-box"
                class="mb-3 hidden rounded-2xl border border-emerald-500/30 bg-emerald-950/80 px-4 py-3 shadow-2xl transition-all"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0 border-l-2 border-emerald-500 pl-3">
                        <div id="reply-preview-author" class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider"></div>
                        <p id="reply-preview-text" class="mt-0.5 truncate text-sm text-emerald-100/70"></p>
                    </div>
                    <button type="button" id="clear-reply-btn" class="p-1 hover:bg-white/5 rounded-full text-slate-400 hover:text-red-400 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <form id="chat-form" class="flex items-center gap-3">
                <input type="hidden" id="reply-to-mid" name="reply_to_mid">

                <div class="flex-1 relative group">
                    <input
                        type="text"
                        id="message-input"
                        autocomplete="off"
                        placeholder="Ada yang bisa kami bantu, {{ explode(' ', Auth::user()->full_name)[0] }}?"
                        class="w-full rounded-2xl border border-emerald-700/50 bg-emerald-950/40 px-5 py-4 text-white placeholder:text-emerald-100/20 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/30 transition-all shadow-inner"
                    >
                </div>

                <button
                    type="submit"
                    class="bg-emerald-500 hover:bg-emerald-400 text-emerald-950 p-4 rounded-2xl font-bold transition-all shadow-lg shadow-emerald-900/40 active:scale-95 flex items-center justify-center"
                >
                    <span class="hidden sm:inline mr-2 pl-1">Kirim</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </form>

            <p class="text-center text-[10px] text-emerald-100/20 mt-4 tracking-widest uppercase italic">
                Pastikan koneksi internet Anda stabil
            </p>
        </div>
    </div>
</div>
@endsection