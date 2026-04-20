@extends('layouts.admin')

@section('title', 'Manajemen Alsintan')
@section('header_title', 'Daftar Inventaris Alat & Mesin Pertanian')

@section('content')
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl flex items-start shadow-sm">
            <div class="ml-3">
                <p class="text-sm text-emerald-800 font-bold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white p-5 rounded-3xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-stone-100 mb-8">
        <form action="{{ route('admin.alsintan.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4 items-end" id="filterForm">
            
            <div class="flex-1 w-full relative group">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-1.5 pl-1">Pencarian</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="w-full border border-stone-200 rounded-xl pl-11 pr-4 py-3 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-medium placeholder-stone-400" 
                        placeholder="Cari Nama Alat atau Model...">
                    <svg class="w-5 h-5 text-stone-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="w-full lg:w-44 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-1.5 pl-1">Kategori</label>
                <input type="hidden" name="category" value="{{ request('category') }}">
                
                @php
                    $currentCategory = request('category', '');
                    $activeCatName = 'Semua Kategori';
                    foreach($categories as $cat) {
                        if($cat->id == $currentCategory) $activeCatName = $cat->name;
                    }
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-xl px-4 py-3 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-medium flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $activeCatName }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-1.5 text-sm text-stone-600 font-medium max-h-48 overflow-y-auto">
                        <li data-value="" class="dropdown-item px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentCategory == '' ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                            Semua Kategori
                        </li>
                        @foreach($categories as $cat)
                            <li data-value="{{ $cat->id }}" class="dropdown-item px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentCategory == $cat->id ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $cat->name }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full lg:w-40 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-1.5 pl-1">Kondisi Alat</label>
                <input type="hidden" name="condition" value="{{ request('condition') }}">
                
                @php
                    $condLabels = ['' => 'Semua Kondisi', 'ready' => 'Bagus / Siap', 'maintenance' => 'Perawatan', 'broken' => 'Rusak'];
                    $currentCond = request('condition', '');
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-xl px-4 py-3 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-medium flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $condLabels[$currentCond] ?? 'Semua Kondisi' }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-1.5 text-sm text-stone-600 font-medium">
                        @foreach($condLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentCond == $val ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full lg:w-44 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-1.5 pl-1">Urutkan</label>
                <input type="hidden" name="sort" value="{{ request('sort', 'terbaru') }}">
                
                @php
                    $sortLabels = ['terbaru' => 'Data Terbaru', 'stok_banyak' => 'Stok Terbanyak', 'stok_sedikit' => 'Stok Sedikit'];
                    $currentSort = request('sort', 'terbaru');
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-xl px-4 py-3 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-medium flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $sortLabels[$currentSort] ?? 'Data Terbaru' }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-1.5 text-sm text-stone-600 font-medium">
                        @foreach($sortLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentSort == $val ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex gap-2 w-full lg:w-auto mt-2 lg:mt-0">
                <button type="submit" class="flex-1 lg:flex-none bg-emerald-600 hover:bg-emerald-700 text-white px-7 py-3 rounded-xl font-bold shadow-[0_4px_12px_rgba(5,150,105,0.2)] hover:shadow-[0_6px_16px_rgba(5,150,105,0.3)] transition-all flex items-center justify-center gap-2 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Data
                </button>
                
                @if(request()->anyFilled(['search', 'category', 'condition']) || request('sort') !== 'terbaru' && request()->filled('sort'))
                    <a href="{{ route('admin.alsintan.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-500 hover:text-rose-600 px-4 py-3 rounded-xl font-bold transition-all flex items-center justify-center border border-rose-100" title="Reset/Hapus Filter">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-emerald-900">Daftar Aset Alsintan</h3>
        <a href="{{ route('admin.alsintan.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold shadow-[0_4px_12px_rgba(5,150,105,0.2)] transition-all flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Alat Baru
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-stone-100 w-full overflow-hidden relative">
        <div class="overflow-x-auto"> 
            <table class="w-full text-left min-w-[900px]">
                <thead>
                    <tr class="bg-stone-50 text-stone-500 text-xs font-bold uppercase tracking-widest border-b-2 border-stone-200">
                        <th class="p-5 w-16 text-center rounded-tl-xl">No</th>
                        <th class="p-5 w-[30%]">Nama Alat / Mesin</th>
                        <th class="p-5 text-center">Stok Terpakai</th>
                        <th class="p-5 text-center">Stok Rusak</th>
                        <th class="p-5 text-center bg-stone-50/80">Total Aset</th>
                        <th class="p-5 text-center">Status Gudang</th>
                        <th class="p-5 text-center rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-stone-800 text-base">
            @forelse($alsintans as $index => $item)
                <tr class="border-b border-stone-100 hover:bg-stone-50/50 transition-colors group/row">
                    <td class="p-5 text-center text-stone-400 font-bold">{{ $index + 1 }}</td>
                    
                    <td class="p-5">
                        <div class="relative group/tooltip w-fit cursor-help">
                            
                            <span class="font-black text-emerald-900 text-lg border-b border-dashed border-emerald-300 group-hover/tooltip:text-emerald-600 transition-colors flex items-center gap-2">
                                {{ $item->name }}
                                <svg class="w-4 h-4 text-stone-400 group-hover/tooltip:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                            
                            <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                
                                <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                
                                <div class="relative z-10 bg-white p-5 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                    
                                    @if(!empty($item->image)) 
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" 
                                             class="w-[80vw] h-[60vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                    @else
                                        <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                            <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-5 text-center">
                                        <p class="text-3xl font-black text-stone-800">{{ $item->name }}</p>
                                        <p class="text-sm font-bold text-emerald-600 uppercase tracking-widest mt-2 bg-emerald-50 px-4 py-1.5 rounded-lg inline-block">
                                            {{ $item->category->name ?? 'Kategori Umum' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-[11px] text-stone-400 uppercase tracking-tighter mt-1">{{ $item->category->name ?? 'Umum' }}</div>
                    </td>
                    
                    <td class="p-5 text-center">
                        <div class="font-mono text-lg font-bold text-blue-600">
                            {{ $item->stok_terpakai ?? 0 }}
                        </div>
                    </td>

                    <td class="p-5 text-center">
                        <div class="font-mono text-lg font-bold text-rose-500">
                            {{ $item->maintenance_stock ?? 0 }}
                        </div>
                    </td>

                    <td class="p-5 text-center bg-stone-50/50">
                        <div class="font-mono text-xl font-black text-stone-800">
                            {{ $item->total_stock }}
                        </div>
                    </td>

                    <td class="p-5 text-center">
                        @php
                            $terpakai = $item->stok_terpakai ?? 0;
                            $rusak = $item->maintenance_stock ?? 0;
                            $tersedia = $item->total_stock - ($terpakai + $rusak);
                        @endphp
                        
                        @if($tersedia > 0)
                            <span class="inline-flex items-center gap-2 text-emerald-700 font-black text-xs bg-emerald-100 px-3 py-1.5 rounded-lg">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                {{ $tersedia }} Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 text-stone-500 font-black text-xs bg-stone-200 px-3 py-1.5 rounded-lg">
                                <span class="w-2 h-2 rounded-full bg-stone-400"></span>
                                Kosong
                            </span>
                        @endif
                    </td>

                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-3 relative z-20">
                            <a href="{{ route('admin.alsintan.edit', $item->id) }}" class="p-2.5 text-stone-400 hover:text-amber-600 bg-white hover:bg-amber-50 rounded-xl transition-all shadow-sm border border-stone-200 hover:border-amber-200" title="Edit Data">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </a>
                            <form action="{{ route('admin.alsintan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini? Data tidak dapat dikembalikan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2.5 text-stone-400 hover:text-rose-600 bg-white hover:bg-rose-50 rounded-xl transition-all shadow-sm border border-stone-200 hover:border-rose-200" title="Hapus Aset">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-12 text-center text-stone-400 text-lg font-medium">
                        Belum ada data Alat / Mesin Pertanian yang sesuai.
                    </td>
                </tr>
            @endforelse
            </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.custom-dropdown');
            dropdowns.forEach(dropdown => {
                const trigger = dropdown.querySelector('.dropdown-trigger');
                const menu = dropdown.querySelector('.dropdown-menu');
                const label = dropdown.querySelector('.dropdown-label');
                const hiddenInput = dropdown.querySelector('input[type="hidden"]');
                const items = dropdown.querySelectorAll('.dropdown-item');

                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    dropdowns.forEach(d => { if (d !== dropdown) closeMenu(d.querySelector('.dropdown-menu')); });
                    if (menu.classList.contains('hidden')) openMenu(menu); else closeMenu(menu);
                });

                items.forEach(item => {
                    item.addEventListener('click', () => {
                        label.innerText = item.innerText;
                        hiddenInput.value = item.getAttribute('data-value');
                        items.forEach(i => i.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-bold'));
                        item.classList.add('bg-emerald-50', 'text-emerald-700', 'font-bold');
                        closeMenu(menu);
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('.custom-dropdown')) {
                    dropdowns.forEach(d => closeMenu(d.querySelector('.dropdown-menu')));
                }
            });

            function openMenu(menu) {
                menu.classList.remove('hidden');
                setTimeout(() => {
                    menu.classList.remove('opacity-0', 'scale-95');
                    menu.classList.add('opacity-100', 'scale-100');
                }, 10);
            }

            function closeMenu(menu) {
                menu.classList.remove('opacity-100', 'scale-100');
                menu.classList.add('opacity-0', 'scale-95');
                setTimeout(() => { menu.classList.add('hidden'); }, 200); 
            }
        });
    </script>
@endsection