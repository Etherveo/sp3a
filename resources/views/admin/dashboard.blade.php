@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Ringkasan Sistem')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8 pb-10">
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <div class="bg-white p-5 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-stone-200 flex items-center gap-4 sm:gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-700 shrink-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-0.5 sm:mb-1">Total Alat</p>
                <h4 class="text-2xl sm:text-3xl lg:text-4xl font-black text-stone-900">{{ $totalAlat ?? 0 }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-stone-200 flex items-center gap-4 sm:gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 shrink-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-0.5 sm:mb-1">Dipinjam</p>
                <h4 class="text-2xl sm:text-3xl lg:text-4xl font-black text-blue-900">{{ $pinjamAktif ?? 0 }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-stone-200 flex items-center gap-4 sm:gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-rose-100 rounded-xl flex items-center justify-center text-rose-700 shrink-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-0.5 sm:mb-1">Laporan</p>
                <h4 class="text-2xl sm:text-3xl lg:text-4xl font-black text-rose-900">{{ $laporanPending ?? 0 }}</h4>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 lg:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-stone-200 flex items-center gap-4 sm:gap-5 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-amber-100 rounded-xl flex items-center justify-center text-amber-700 shrink-0">
                <svg class="w-7 h-7 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <div>
                <p class="text-[10px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-0.5 sm:mb-1">Petani</p>
                <h4 class="text-2xl sm:text-3xl lg:text-4xl font-black text-amber-900">{{ $totalUser ?? 0 }}</h4>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 sm:gap-8">
        
        <div class="xl:col-span-2 bg-white p-5 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl shadow-sm border border-stone-200 w-full overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
                <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-emerald-900">Aktivitas Terakhir</h3>
                <a href="{{ route('admin.transaction.index') }}" class="text-xs sm:text-sm font-bold text-emerald-700 bg-emerald-50 px-4 py-2 sm:px-6 sm:py-3 rounded-lg sm:rounded-xl hover:bg-emerald-100 text-center w-full sm:w-auto transition-all">
                    Lihat Semua
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[500px]">
                    <thead>
                        <tr class="text-stone-400 text-[10px] sm:text-xs font-bold uppercase tracking-widest border-b border-stone-100">
                            <th class="pb-3 px-2">Nama Peminjam</th>
                            <th class="pb-3 px-2">Alat</th>
                            <th class="pb-3 px-2 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm sm:text-base lg:text-lg">
                        @if(isset($recentTransactions))
                            @forelse($recentTransactions as $trx)
                            <tr class="border-b border-stone-50 hover:bg-stone-50 transition-colors group/row">
                                <td class="py-4 px-2">
                                    <div class="font-bold text-stone-800">{{ $trx->user->full_name }}</div>
                                    <div class="text-[10px] sm:text-xs text-stone-400 mt-0.5">{{ $trx->created_at->diffForHumans() }}</div>
                                </td>
                                
                                <td class="py-4 px-2">
                                    <div class="relative group/tooltip w-fit cursor-help">
                                        <span class="font-black text-emerald-900 text-base sm:text-lg border-b border-dashed border-emerald-300 group-hover/tooltip:text-emerald-600 transition-colors flex items-center gap-2 relative z-10">
                                            {{ $trx->alsintan->name }}
                                            <svg class="w-4 h-4 text-stone-400 group-hover/tooltip:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </span>
                                        
                                        <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                            <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                            
                                            <div class="relative z-10 bg-white p-5 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                                
                                                @if(!empty($trx->alsintan->image)) 
                                                    <img src="{{ asset('storage/' . $trx->alsintan->image) }}" alt="{{ $trx->alsintan->name }}" 
                                                         class="w-[80vw] h-[60vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                                @else
                                                    <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                                        <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                        <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                                    </div>
                                                @endif
                                                
                                                <div class="mt-5 text-center">
                                                    <p class="text-3xl font-black text-stone-800">{{ $trx->alsintan->name }}</p>
                                                    <p class="text-sm font-bold text-emerald-600 uppercase tracking-widest mt-2 bg-emerald-50 px-4 py-1.5 rounded-lg inline-block">
                                                        {{ $trx->alsintan->category->name ?? 'Kategori Umum' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </td>
                                
                                <td class="py-4 px-2 text-center">
                                    <span class="bg-stone-100 text-stone-600 px-3 py-1.5 rounded-lg text-[9px] sm:text-[10px] font-black uppercase tracking-widest">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="py-10 text-center text-stone-400 text-sm font-medium">Belum ada aktivitas.</td></tr>
                            @endforelse
                        @else
                            <tr><td colspan="3" class="py-10 text-center text-stone-400 text-sm font-medium">Data transaksi belum tersedia.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-emerald-900 p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl shadow-lg flex flex-col justify-center relative overflow-hidden h-full min-h-[250px]">
            <svg class="absolute -right-8 -bottom-8 w-40 sm:w-56 h-40 sm:h-56 text-emerald-800 opacity-30 transform rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.17 3.82 21.34L5.71 22L7.66 17.12C8.88 14.07 10.74 11 13 11C15 11 17 12 18 13C20 15 18 19 18 19H20C20 19 22 15 20 12C19 10 17 9 15 9V5C15 3 13 2 12 2C11 2 9 3 9 5V8C11 8 13 8 17 8Z"/></svg>
            
            <div class="relative z-10 text-center xl:text-left">
                <h4 class="text-white font-bold text-xl sm:text-2xl lg:text-3xl mb-3 sm:mb-4">Butuh Bantuan?</h4>
                <p class="text-emerald-100 text-sm sm:text-base leading-relaxed mb-6 sm:mb-8">Klik tombol di bawah untuk melihat panduan atau hubungi teknisi.</p>
                <button class="w-full bg-white text-emerald-900 py-3 sm:py-4 rounded-xl font-black text-sm sm:text-base shadow-lg hover:bg-emerald-50 transition-all uppercase tracking-widest">
                    Buka Panduan
                </button>
            </div>
        </div>
        
    </div>
</div>
@endsection