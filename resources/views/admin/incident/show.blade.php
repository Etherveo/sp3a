@extends('layouts.admin')

@section('title', 'Tinjau Laporan')
@section('header_title', 'Detail Laporan Insiden')

@section('content')
    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
        
        <div class="lg:col-span-2 space-y-6 sm:space-y-8">
            <div class="bg-white p-6 sm:p-10 rounded-[2rem] shadow-sm border border-stone-100">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 border-b border-stone-100 pb-6">
                    <h3 class="text-xl sm:text-2xl font-black text-emerald-900 flex items-center gap-3">
                        Tiket Laporan
                        @if($incident->category === 'alat_rusak')
                            <span class="bg-rose-100 text-rose-700 px-4 py-1.5 rounded-lg text-xs font-black uppercase tracking-widest shadow-sm border border-rose-200">Alat Rusak</span>
                        @elseif($incident->category === 'bug_sistem')
                            <span class="bg-amber-100 text-amber-700 px-4 py-1.5 rounded-lg text-xs font-black uppercase tracking-widest shadow-sm border border-amber-200">Bug Sistem</span>
                        @else
                            <span class="bg-blue-100 text-blue-700 px-4 py-1.5 rounded-lg text-xs font-black uppercase tracking-widest shadow-sm border border-blue-200">Umum</span>
                        @endif
                    </h3>
                    <span class="text-stone-400 text-sm font-bold bg-stone-50 px-3 py-1.5 rounded-lg border border-stone-100">
                        {{ \Carbon\Carbon::parse($incident->created_at)->format('d F Y - H:i') }} WIB
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-6 mb-10">
                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Nama Pelapor</p>
                        <p class="font-black text-stone-800 text-xl">{{ $incident->user->full_name }}</p>
                        <p class="font-bold text-stone-500 text-sm mt-1">{{ $incident->user->nama_kelompok_tani ?? 'Individu' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Ref. Peminjaman</p>
                        @if($incident->transaction)
                            <div class="flex flex-col items-start gap-2">
                                <span class="font-mono font-bold text-emerald-900 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200 text-lg">
                                    {{ $incident->transaction->formatted_id }}
                                </span>
                                <a href="{{ route('admin.transaction.show', $incident->transaction->id) }}" target="_blank" class="text-xs font-black text-blue-600 hover:text-blue-800 hover:underline flex items-center gap-1 bg-blue-50 px-2 py-1 rounded transition-colors">
                                    Lihat Dokumen Asli
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            </div>
                        @else
                            <span class="text-stone-400 font-bold italic text-base bg-stone-50 px-3 py-1.5 rounded-lg border border-stone-100 inline-block">Tidak Ada (Umum)</span>
                        @endif
                    </div>
                    
                    <div class="sm:col-span-2">
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Alamat Lengkap</p>
                        <p class="font-bold text-stone-700 text-base leading-relaxed">{{ $incident->user->address ?? 'Alamat tidak diisi' }}</p>
                    </div>
                </div>

                @if($incident->category === 'alat_rusak' && $incident->alsintan)
                <div class="bg-rose-50 p-6 sm:p-8 rounded-[1.5rem] border border-rose-200 mb-10 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-6 shadow-sm">
                    <div>
                        <p class="text-xs font-black text-rose-500 uppercase tracking-widest mb-3">Detail Alat Bermasalah</p>
                        
                        <div class="relative group/tooltip w-fit cursor-help">
                            <span class="font-black text-rose-900 text-2xl border-b-2 border-dashed border-rose-300 group-hover/tooltip:text-rose-600 transition-colors flex items-center gap-2 relative z-10">
                                {{ $incident->alsintan->name }}
                                <svg class="w-5 h-5 text-rose-400 group-hover/tooltip:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                            
                            <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                <div class="relative z-10 bg-white p-5 sm:p-6 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                    
                                    @if(!empty($incident->alsintan->image)) 
                                        <img src="{{ asset('storage/' . $incident->alsintan->image) }}" alt="{{ $incident->alsintan->name }}" 
                                             class="w-[85vw] h-[55vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                    @else
                                        <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                            <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-5 text-center">
                                        <p class="text-3xl font-black text-stone-800">{{ $incident->alsintan->name }}</p>
                                        <p class="text-sm font-bold text-rose-600 uppercase tracking-widest mt-2 bg-rose-50 px-4 py-1.5 rounded-lg inline-block border border-rose-100">
                                            Dilaporkan Rusak: {{ $incident->qty }} Unit
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="text-base font-bold text-rose-700 mt-2">Model/Tipe: {{ $incident->alsintan->model ?? '-' }}</p>
                    </div>
                    
                    <div class="text-left sm:text-center bg-white px-8 py-5 rounded-2xl border border-rose-100 shadow-sm shrink-0 w-full sm:w-auto">
                        <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-1">Jumlah Rusak</p>
                        <p class="text-4xl font-black text-rose-600">{{ $incident->qty }} <span class="text-lg font-bold text-rose-300">Unit</span></p>
                    </div>
                </div>
                @endif

                <div>
                    <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-3">Deskripsi / Kronologi Laporan</p>
                    <div class="bg-stone-50 p-6 sm:p-8 rounded-3xl border border-stone-200 text-stone-800 leading-relaxed whitespace-pre-line text-lg font-medium shadow-inner">
                        {{ $incident->description }}
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 sm:p-8 rounded-[2rem] shadow-sm border border-stone-100 sticky top-28">
                <h3 class="text-xl font-black text-emerald-900 mb-6 border-b border-stone-100 pb-4">Tindak Lanjut Admin</h3>
                
                <form action="{{ route('admin.incident.update', $incident->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2.5">Status Penanganan</label>
                        <div class="relative">
                            <select name="status" required class="appearance-none w-full border-2 border-stone-200 rounded-2xl px-5 py-4 text-stone-800 bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all cursor-pointer font-bold text-base pr-10">
                                <option value="pending" {{ $incident->status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                <option value="reviewed" {{ $incident->status == 'reviewed' ? 'selected' : '' }}>Sedang Ditinjau / Proses</option>
                                <option value="resolved" {{ $incident->status == 'resolved' ? 'selected' : '' }}>Selesai (Resolved)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-stone-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="flex justify-between items-end mb-2.5">
                            <span class="block text-xs font-bold text-stone-500 uppercase tracking-widest">Balasan Admin <span class="text-rose-500">*</span></span>
                        </label>
                        <textarea name="admin_reply" rows="6" required class="w-full border-2 border-stone-200 rounded-2xl px-5 py-4 text-stone-800 bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-medium text-base leading-relaxed placeholder-stone-400" placeholder="Ketikkan solusi atau balasan kepada pelapor di sini... (Misal: Baik Pak, teknisi kami akan datang besok pagi).">{{ $incident->admin_reply }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-stone-100">
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-xl font-black text-base shadow-[0_4px_12px_rgba(5,150,105,0.2)] hover:shadow-[0_6px_16px_rgba(5,150,105,0.3)] transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            Simpan & Kirim Balasan
                        </button>
                        
                        <a href="{{ route('admin.incident.index') }}" class="block text-center mt-5 text-stone-400 hover:text-stone-600 font-bold text-sm transition-colors">
                            Kembali ke Daftar Laporan
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection