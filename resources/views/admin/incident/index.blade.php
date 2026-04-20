@extends('layouts.admin')

@section('title', 'Laporan & Insiden')
@section('header_title', 'Daftar Laporan Petani & Operator')

@section('content')
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-5 rounded-2xl flex items-start shadow-sm">
            <div class="ml-3">
                <p class="text-base text-emerald-800 font-bold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-stone-100 mb-8">
        <form action="{{ route('admin.incident.index') }}" method="GET" class="flex flex-col xl:flex-row gap-4 xl:items-end" id="filterForm">
            
            <div class="flex-1 w-full relative group">
                <label class="block text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Pencarian Laporan</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="w-full border-2 border-stone-200 rounded-2xl pl-12 pr-5 py-3.5 sm:py-4 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-base text-stone-800 font-bold placeholder-stone-400" 
                        placeholder="Cari Nama Pelapor atau Isi Laporan...">
                    <svg class="w-6 h-6 text-stone-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="w-full xl:w-56 custom-dropdown relative">
                <label class="block text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Kategori</label>
                <input type="hidden" name="category" value="{{ request('category') }}">
                
                @php
                    $catLabels = ['' => 'Semua Kategori', 'alat_rusak' => 'Alat Rusak', 'bug_sistem' => 'Error Sistem', 'masalah_permohonan' => 'Masalah Permohonan'];
                    $currentCat = request('category', '');
                @endphp

                <button type="button" class="dropdown-trigger w-full border-2 border-stone-200 rounded-2xl px-5 py-3.5 sm:py-4 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-base text-stone-700 font-bold flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $catLabels[$currentCat] ?? 'Semua Kategori' }}</span>
                    <svg class="w-5 h-5 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-2 text-base text-stone-600 font-medium">
                        @foreach($catLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-5 py-3.5 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentCat == $val ? 'bg-emerald-50 text-emerald-700 font-black' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full xl:w-56 custom-dropdown relative">
                <label class="block text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Status Penanganan</label>
                <input type="hidden" name="status" value="{{ request('status') }}">
                
                @php
                    $statusLabels = ['' => 'Semua Status', 'pending' => '⏳ Menunggu', 'reviewed' => '🔍 Ditinjau', 'resolved' => '✅ Selesai'];
                    $currentStatus = request('status', '');
                @endphp

                <button type="button" class="dropdown-trigger w-full border-2 border-stone-200 rounded-2xl px-5 py-3.5 sm:py-4 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-base text-stone-700 font-bold flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $statusLabels[$currentStatus] ?? 'Semua Status' }}</span>
                    <svg class="w-5 h-5 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-2 text-base text-stone-600 font-medium">
                        @foreach($statusLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-5 py-3.5 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentStatus == $val ? 'bg-emerald-50 text-emerald-700 font-black' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex gap-3 w-full xl:w-auto mt-4 xl:mt-0">
                <button type="submit" class="flex-1 xl:flex-none bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3.5 sm:py-4 rounded-2xl font-black shadow-[0_4px_12px_rgba(5,150,105,0.2)] hover:shadow-[0_6px_16px_rgba(5,150,105,0.3)] transition-all flex items-center justify-center gap-2 text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>
                
                @if(request()->anyFilled(['search', 'category', 'status']) || request('sort') !== 'terbaru' && request()->filled('sort'))
                    <a href="{{ route('admin.incident.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-500 hover:text-rose-600 px-5 py-3.5 sm:py-4 rounded-2xl font-bold transition-all flex items-center justify-center border border-rose-100" title="Reset/Hapus Filter">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-stone-100 w-full overflow-hidden">
        <h3 class="text-2xl font-black text-emerald-900 mb-6">Tiket Laporan Masuk</h3>

        <div class="overflow-x-auto pb-24">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-stone-50 text-stone-500 text-xs font-bold uppercase tracking-widest border-b-2 border-stone-200">
                        <th class="p-5 w-16 text-center rounded-tl-xl">No</th>
                        <th class="p-5">Pelapor & Waktu</th>
                        <th class="p-5">Kategori / Ref</th>
                        <th class="p-5 w-[25%] max-w-[200px]">Deskripsi Singkat</th>
                        <th class="p-5 text-center">Status</th>
                        <th class="p-5 text-center rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-stone-800 text-base">
                    @forelse($incidents as $index => $item)
                        <tr class="border-b border-stone-100 hover:bg-stone-50/50 transition-colors group/row">
                            <td class="p-5 text-center text-stone-400 font-bold">{{ $index + 1 }}</td>
                            
                            <td class="p-5">
                                <div class="font-black text-emerald-900 text-lg">{{ $item->user->full_name }}</div>
                                <div class="text-sm font-bold text-stone-500 mt-1">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y - H:i') }} WIB</div>
                            </td>

                            <td class="p-5">
                                @if($item->category === 'alat_rusak')
                                    <span class="bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-widest border border-rose-200 shadow-sm inline-block mb-2">Alat Rusak</span>
                                    
                                    @if($item->alsintan)
                                    <div class="relative group/tooltip w-fit cursor-help">
                                        <span class="font-bold text-stone-700 text-sm border-b border-dashed border-stone-300 group-hover/tooltip:text-rose-600 transition-colors flex items-center gap-1.5 relative z-10">
                                            {{ $item->alsintan->name }}
                                            <svg class="w-3.5 h-3.5 text-stone-400 group-hover/tooltip:text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </span>
                                        
                                        <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                            <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                            <div class="relative z-10 bg-white p-5 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                                @if(!empty($item->alsintan->image)) 
                                                    <img src="{{ asset('storage/' . $item->alsintan->image) }}" alt="{{ $item->alsintan->name }}" class="w-[80vw] h-[60vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                                @else
                                                    <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                                        <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                        <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                                    </div>
                                                @endif
                                                <div class="mt-5 text-center">
                                                    <p class="text-3xl font-black text-stone-800">{{ $item->alsintan->name }}</p>
                                                    <p class="text-sm font-bold text-rose-600 uppercase tracking-widest mt-2 bg-rose-50 px-4 py-1.5 rounded-lg border border-rose-100 inline-block">Dilaporkan Rusak: {{ $item->qty }} Unit</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                @elseif($item->category === 'bug_sistem')
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-widest border border-amber-200 shadow-sm inline-block">Bug Sistem</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-[10px] sm:text-xs font-black uppercase tracking-widest border border-blue-200 shadow-sm inline-block">Umum</span>
                                @endif

                                @if($item->transaction)
                                    <div class="mt-2">
                                        <span class="font-mono text-xs font-bold bg-stone-100 text-stone-600 px-2 py-1 rounded-md border border-stone-200">
                                            Ref: {{ $item->transaction->formatted_id }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            
                            <td class="p-5 max-w-[150px] sm:max-w-[250px]">
                                <div class="text-stone-600 text-sm sm:text-base font-medium truncate" title="{{ $item->description }}">
                                    {{ Str::limit($item->description, 60) }}
                                </div>
                            </td>
                            <td class="p-5 text-center">
                                @if($item->status === 'pending')
                                    <span class="bg-amber-100 text-amber-700 px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-sm border border-amber-200">Menunggu</span>
                                @elseif($item->status === 'reviewed')
                                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-sm border border-blue-200">Ditinjau</span>
                                @else
                                    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-widest shadow-sm border border-emerald-200">Selesai</span>
                                @endif
                            </td>
                            
                            <td class="p-5 text-center relative z-20">
                                <a href="{{ route('admin.incident.show', $item->id) }}" title="Tindak Lanjut Laporan"
                                   class="text-emerald-700 hover:text-emerald-900 bg-white hover:bg-emerald-50 px-5 py-2.5 rounded-xl font-bold transition-all border border-stone-200 hover:border-emerald-300 shadow-sm text-sm whitespace-nowrap inline-flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-stone-400 text-lg font-medium">
                                Belum ada laporan insiden yang sesuai dengan filter.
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
                    dropdowns.forEach(d => {
                        if (d !== dropdown) closeMenu(d.querySelector('.dropdown-menu'));
                    });
                    if (menu.classList.contains('hidden')) {
                        openMenu(menu);
                    } else {
                        closeMenu(menu);
                    }
                });

                items.forEach(item => {
                    item.addEventListener('click', () => {
                        label.innerText = item.innerText;
                        hiddenInput.value = item.getAttribute('data-value');
                        items.forEach(i => i.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-black'));
                        item.classList.add('bg-emerald-50', 'text-emerald-700', 'font-black');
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
                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 200); 
            }
        });
    </script>
@endsection