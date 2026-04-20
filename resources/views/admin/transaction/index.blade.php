@extends('layouts.admin')

@section('title', 'Manajemen Peminjaman')
@section('header_title', 'Daftar Permohonan Peminjaman')

@section('content')
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl flex items-start shadow-sm">
            <div class="ml-3">
                <p class="text-sm text-emerald-800 font-bold">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white p-5 sm:p-6 lg:p-8 rounded-3xl shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-stone-100 mb-8">
        <form action="{{ route('admin.transaction.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4 items-end" id="filterForm">
            
            <div class="flex-1 w-full relative group">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Pencarian</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="w-full border border-stone-200 rounded-2xl pl-12 pr-4 py-3.5 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-medium placeholder-stone-400" 
                        placeholder="Cari ID, Nama, Kelompok...">
                    <svg class="w-5 h-5 text-stone-400 absolute left-4 top-1/2 -translate-y-1/2 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="w-full lg:w-48 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Status</label>
                <input type="hidden" name="status" value="{{ request('status') }}">
                
                @php
                    $statusLabels = ['' => 'Semua Status', 'pending' => 'Menunggu', 'approved' => 'Dipinjam', 'returning' => 'Masa Habis', 'completed' => 'Selesai', 'rejected' => 'Ditolak'];
                    $currentStatus = request('status', '');
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-2xl px-5 py-3.5 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-bold flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $statusLabels[$currentStatus] ?? 'Semua Status' }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-2 text-sm text-stone-600 font-medium">
                        @foreach($statusLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-5 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentStatus == $val ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full lg:w-48 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Waktu</label>
                <input type="hidden" name="date_filter" value="{{ request('date_filter') }}">
                
                @php
                    $dateLabels = ['' => 'Semua Waktu', 'hari_ini' => 'Hari Ini', 'minggu_ini' => '7 Hari Terakhir', 'bulan_ini' => 'Bulan Ini'];
                    $currentDate = request('date_filter', '');
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-2xl px-5 py-3.5 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-bold flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $dateLabels[$currentDate] ?? 'Semua Waktu' }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-2 text-sm text-stone-600 font-medium">
                        @foreach($dateLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-5 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentDate == $val ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="w-full lg:w-56 custom-dropdown relative">
                <label class="block text-[10px] font-bold text-stone-400 uppercase tracking-widest mb-2 pl-1">Prioritas Urutan</label>
                <input type="hidden" name="sort" value="{{ request('sort', 'terbaru') }}">
                
                @php
                    $sortLabels = ['terbaru' => 'Pengajuan Terbaru', 'terlama' => 'Pengajuan Terlama', 'terdekat' => 'Jadwal Terdekat'];
                    $currentSort = request('sort', 'terbaru');
                @endphp

                <button type="button" class="dropdown-trigger w-full border border-stone-200 rounded-2xl px-5 py-3.5 bg-stone-50/50 hover:bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all text-sm text-stone-700 font-bold flex justify-between items-center text-left">
                    <span class="dropdown-label truncate">{{ $sortLabels[$currentSort] ?? 'Pengajuan Terbaru' }}</span>
                    <svg class="w-4 h-4 text-stone-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div class="dropdown-menu hidden absolute z-50 w-full mt-2 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden origin-top opacity-0 scale-95 transition-all duration-200">
                    <ul class="py-2 text-sm text-stone-600 font-medium">
                        @foreach($sortLabels as $val => $label)
                            <li data-value="{{ $val }}" class="dropdown-item px-5 py-3 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer transition-colors {{ $currentSort == $val ? 'bg-emerald-50 text-emerald-700 font-bold' : '' }}">
                                {{ $label }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex gap-3 w-full lg:w-auto mt-4 lg:mt-0">
                <button type="submit" class="flex-1 lg:flex-none bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3.5 rounded-2xl font-black shadow-[0_4px_12px_rgba(5,150,105,0.2)] hover:shadow-[0_6px_16px_rgba(5,150,105,0.3)] transition-all flex items-center justify-center gap-2 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>
                
                @if(request()->anyFilled(['search', 'status', 'date_filter']) || request('sort') !== 'terbaru' && request()->filled('sort'))
                    <a href="{{ route('admin.transaction.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-500 hover:text-rose-600 px-5 py-3.5 rounded-2xl font-bold transition-all flex items-center justify-center border border-rose-100" title="Reset Filter">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-stone-100 w-full overflow-hidden">
        <h3 class="text-2xl font-bold text-emerald-900 mb-6">Riwayat & Permohonan Peminjaman</h3>

        <div class="overflow-x-auto pb-4">
            <table class="w-full text-left border-collapse min-w-[1000px]"> 
                <thead>
                    <tr class="bg-stone-50 text-stone-500 text-xs font-bold uppercase tracking-widest border-b-2 border-stone-200">
                        <th class="p-5 rounded-tl-xl w-24">ID TRX</th>
                        <th class="p-5">Nama Pemohon</th>
                        <th class="p-5">Waktu Pengajuan</th> 
                        <th class="p-5 w-[25%]">Alat Dipinjam</th>
                        <th class="p-5 text-center">Jenis</th>
                        <th class="p-5">Periode Pinjam</th> 
                        <th class="p-5 text-center">Status</th>
                        <th class="p-5 text-center rounded-tr-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-stone-800 text-base">
                    @forelse($transactions as $item)
                        <tr class="border-b border-stone-100 hover:bg-stone-50/50 transition-colors group/row">
                            
                            <td class="p-5">
                                <span class="font-mono text-sm font-bold bg-stone-100 text-stone-600 px-3 py-1.5 rounded-lg border border-stone-200">
                                    {{ $item->formatted_id }}
                                </span>
                            </td>
                            
                            <td class="p-5">
                                <div class="font-black text-emerald-900 text-lg">{{ $item->user->full_name }}</div>
                                <div class="text-sm font-semibold text-stone-500 mt-1">{{ $item->user->nama_kelompok_tani ?? 'Individu' }}</div>
                            </td>
                            
                            <td class="p-5">
                                <div class="font-bold text-stone-800">{{ $item->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs font-semibold text-stone-500 uppercase tracking-widest mt-1">{{ $item->created_at->format('H:i') }} WIB</div>
                                @if($item->loan_type === 'perpanjangan' && $item->updated_at->gt($item->created_at))
                                    <div class="text-[10px] text-purple-600 font-bold uppercase tracking-widest mt-2" title="Diperbarui pada: {{ $item->updated_at->format('d/m/Y H:i') }}">
                                        Diperbarui!
                                    </div>
                                @endif
                            </td>

                            <td class="p-5">
                                <div class="relative group/tooltip w-fit cursor-help">
                                    
                                    <span class="font-black text-emerald-900 text-lg border-b border-dashed border-emerald-300 group-hover/tooltip:text-emerald-600 transition-colors flex items-center gap-2 relative z-10">
                                        {{ $item->alsintan->name }}
                                        <svg class="w-4 h-4 text-stone-400 group-hover/tooltip:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </span>
                                    
                                    <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                        <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                        
                                        <div class="relative z-10 bg-white p-5 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                            
                                            @if(!empty($item->alsintan->image)) 
                                                <img src="{{ asset('storage/' . $item->alsintan->image) }}" alt="{{ $item->alsintan->name }}" 
                                                     class="w-[80vw] h-[60vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                            @else
                                                <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                                    <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                                </div>
                                            @endif
                                            
                                            <div class="mt-5 text-center">
                                                <p class="text-3xl font-black text-stone-800">{{ $item->alsintan->name }}</p>
                                                <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mt-2 bg-blue-50 px-4 py-1.5 rounded-lg inline-block border border-blue-100">
                                                    {{ $item->qty }} Unit Dipinjam
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm font-bold text-stone-500 mt-1"><span class="text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">{{ $item->qty }} Unit</span></div>
                            </td>

                            <td class="p-5 text-center">
                                @if($item->loan_type === 'perpanjangan')
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-purple-200 shadow-sm">Perpanjangan</span>
                                @else
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-blue-200 shadow-sm">Baru</span>
                                @endif
                            </td>
                            
                            <td class="p-5">
                                <div class="text-sm font-bold text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-lg inline-block border border-emerald-100">
                                    {{ \Carbon\Carbon::parse($item->pickup_date)->format('d/m/y') }} <span class="text-emerald-400 mx-1">➜</span> {{ \Carbon\Carbon::parse($item->return_date)->format('d/m/y') }}
                                </div>
                            </td>
                            
                            <td class="p-5 text-center">
                                @if($item->status === 'pending')
                                    <span class="bg-amber-100 text-amber-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-sm">Menunggu</span>
                                @elseif(in_array($item->status, ['approved', 'active']))
                                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-sm">Dipinjam</span>
                                @elseif($item->status === 'returning')
                                    <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest animate-pulse shadow-sm border border-purple-200">Masa Habis</span>
                                @elseif($item->status === 'completed')
                                    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-sm border border-emerald-200">Selesai</span>
                                @else
                                    <span class="bg-rose-100 text-rose-700 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest shadow-sm">Ditolak</span>
                                @endif
                            </td>
                            
                            <td class="p-5 text-center relative z-20">
                                <div class="flex justify-center items-center gap-3">
                                    @if($item->proposal_file)
                                        <a href="{{ asset('storage/' . $item->proposal_file) }}" target="_blank" title="Buka PDF Proposal"
                                           class="text-rose-500 hover:text-rose-700 bg-white hover:bg-rose-50 p-2.5 rounded-xl transition-all shadow-sm border border-stone-200 hover:border-rose-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.transaction.show', $item->id) }}" title="Lihat Detail Transaksi"
                                       class="text-emerald-600 hover:text-emerald-800 bg-white hover:bg-emerald-50 p-2.5 rounded-xl transition-all shadow-sm border border-stone-200 hover:border-emerald-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-12 text-center text-stone-400 text-lg font-medium">
                                Belum ada data permohonan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            @if(method_exists($transactions, 'links'))
                <div class="mt-8 border-t border-stone-100 pt-6">
                    {{ $transactions->links() }}
                </div>
            @endif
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
                        const value = item.getAttribute('data-value');
                        const text = item.innerText;

                        label.innerText = text;
                        hiddenInput.value = value;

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
                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 200); 
            }
        });
    </script>
@endsection