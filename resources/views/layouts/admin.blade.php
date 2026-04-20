<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Alsintan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-stone-50 text-stone-800 antialiased flex h-screen w-full overflow-hidden">

    <div id="sidebarOverlay" class="fixed inset-0 bg-emerald-950/60 z-40 hidden backdrop-blur-sm transition-opacity lg:hidden" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="bg-emerald-900 text-white w-72 flex-shrink-0 fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col shadow-2xl">
        
        <div class="h-20 flex items-center justify-between px-6 border-b border-emerald-800">
            <div>
                <h1 class="text-xl font-black tracking-tight text-white">Sistem Alsintan</h1>
                <p class="text-emerald-400 text-[10px] font-bold uppercase tracking-widest mt-0.5">Dinas Pertanian</p>
            </div>
            <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-emerald-800 hover:bg-emerald-700 rounded-lg text-emerald-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all font-semibold text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-800 text-white shadow-md' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                Dashboard
            </a>
            <a href="{{ route('admin.alsintan.index') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all font-semibold text-sm {{ request()->routeIs('admin.alsintan.*') ? 'bg-emerald-800 text-white shadow-md' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Katalog Alat
            </a>
            <a href="{{ route('admin.transaction.index') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all font-semibold text-sm {{ request()->routeIs('admin.transaction.*') ? 'bg-emerald-800 text-white shadow-md' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
                Peminjaman
            </a>
            <a href="{{ route('admin.incident.index') }}" class="flex items-center gap-4 px-4 py-3.5 rounded-xl transition-all font-semibold text-sm {{ request()->routeIs('admin.incident.*') ? 'bg-emerald-800 text-white shadow-md' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Laporan Insiden
            </a>
        </nav>

        <div class="p-4 border-t border-emerald-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-3 w-full p-3 bg-emerald-950 text-emerald-300 hover:bg-rose-600 hover:text-white rounded-xl transition-colors font-bold text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-stone-50">
        
        <header class="h-20 bg-white shadow-sm flex items-center justify-between px-4 sm:px-6 lg:px-8 border-b border-stone-200 shrink-0">
            <div class="flex items-center gap-3 sm:gap-4 overflow-hidden">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 bg-emerald-100 text-emerald-800 rounded-lg hover:bg-emerald-200 transition-colors shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-xl sm:text-2xl font-black text-emerald-900 truncate">@yield('header_title')</h2>
            </div>
            
            <div class="hidden sm:flex items-center gap-3 bg-stone-50 px-4 py-2 rounded-xl border border-stone-200 shrink-0">
                <div class="text-right">
                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-widest">Admin</p>
                    <p class="text-sm font-bold text-stone-800">{{ Auth::user()->full_name ?? 'User' }}</p>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 w-full">
            @yield('content')
        </main>
        
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>