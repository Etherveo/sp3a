<div class="fixed bottom-8 right-8 z-50">
    <form action="{{ route('chat.start') }}" method="POST">
        @csrf
        <button
            type="submit"
            class="bg-cyan-600 text-white w-14 h-14 rounded-full flex items-center justify-center hover:bg-cyan-500 shadow-lg transition-all"
            aria-label="Buka chat customer service"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
            </svg>
        </button>
    </form>
</div>