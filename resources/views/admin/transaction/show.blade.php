@extends('layouts.admin')

@section('title', 'Tinjau Permohonan')
@section('header_title', 'Detail Permohonan Peminjaman')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">
        
        <div class="bg-white p-6 sm:p-10 rounded-[2rem] shadow-sm border border-stone-100">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8 border-b border-stone-100 pb-6">
                <div>
                    <div class="mb-3">
                        <p class="text-[11px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-1.5">Nomor Referensi</p>
                        <span class="font-mono text-xl sm:text-2xl font-black text-emerald-900 bg-emerald-50 px-4 py-1.5 rounded-lg border border-emerald-100">
                            {{ $transaction->formatted_id }}
                        </span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-stone-800 mt-3">{{ $transaction->user->full_name }}</h3>
                    
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-stone-500 text-sm font-medium">Jenis Pengajuan:</span>
                        <span class="font-black text-sm px-2 py-0.5 rounded-md {{ $transaction->loan_type == 'perpanjangan' ? 'bg-purple-50 text-purple-700 border border-purple-100' : 'bg-blue-50 text-blue-700 border border-blue-100' }}">
                            {{ strtoupper($transaction->loan_type) }}
                        </span>
                    </div>
                </div>
                
                <div class="text-left md:text-right mt-2 md:mt-0 w-full md:w-auto">
                    <p class="text-[11px] sm:text-xs font-bold text-stone-400 uppercase tracking-widest mb-1.5 md:mb-2">Status Saat Ini</p>
                    @if($transaction->status === 'pending')
                        <span class="bg-amber-100 text-amber-700 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-widest shadow-sm inline-block">Menunggu Review</span>
                    @elseif(in_array($transaction->status, ['approved', 'active']))
                        <span class="bg-blue-100 text-blue-700 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-widest shadow-sm inline-block">Sedang Dipinjam</span>
                    @elseif($transaction->status === 'returning')
                        <span class="bg-purple-100 text-purple-700 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-widest animate-pulse shadow-sm border border-purple-200 inline-block">Masa Habis</span>
                    @elseif($transaction->status === 'completed')
                        <span class="bg-emerald-100 text-emerald-700 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-widest shadow-sm border border-emerald-200 inline-block">Selesai</span>
                    @else
                        <span class="bg-rose-100 text-rose-700 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-widest shadow-sm inline-block">Ditolak</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
                
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-stone-100 pb-3 gap-2">
                        <span class="text-stone-500 text-sm font-medium">Alat yang Diminta</span>
                        
                        <div class="relative group/tooltip w-fit cursor-help">
                            <span class="font-black text-emerald-900 text-lg border-b border-dashed border-emerald-300 group-hover/tooltip:text-emerald-600 transition-colors flex items-center gap-2 relative z-10">
                                {{ $transaction->alsintan->name }}
                                <svg class="w-4 h-4 text-stone-400 group-hover/tooltip:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                            
                            <div class="fixed inset-0 z-[99999] hidden group-hover/tooltip:flex items-center justify-center pointer-events-none">
                                <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"></div>
                                <div class="relative z-10 bg-white p-5 rounded-[2rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.5)] transform scale-95 group-hover/tooltip:scale-100 transition-transform duration-200 ease-out flex flex-col items-center">
                                    
                                    @if(!empty($transaction->alsintan->image)) 
                                        <img src="{{ asset('storage/' . $transaction->alsintan->image) }}" alt="{{ $transaction->alsintan->name }}" 
                                             class="w-[80vw] h-[60vh] md:w-[60vw] md:h-[60vh] lg:w-[40vw] lg:h-[50vh] object-contain rounded-2xl bg-stone-50 border border-stone-100">
                                    @else
                                        <div class="w-80 h-64 bg-stone-50 rounded-2xl border border-stone-100 flex flex-col items-center justify-center text-stone-400">
                                            <svg class="w-16 h-16 mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-base font-bold uppercase tracking-widest opacity-60">Tidak Ada Foto</span>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-5 text-center">
                                        <p class="text-3xl font-black text-stone-800">{{ $transaction->alsintan->name }}</p>
                                        <p class="text-sm font-bold text-emerald-600 uppercase tracking-widest mt-2 bg-emerald-50 px-4 py-1.5 rounded-lg inline-block">
                                            {{ $transaction->alsintan->category->name ?? 'Kategori Umum' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-stone-100 pb-3 gap-2">
                        <span class="text-stone-500 text-sm font-medium">Jumlah Unit</span>
                        <span class="font-black text-stone-800 text-lg">{{ $transaction->qty }} Unit</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-stone-100 pb-3 gap-2">
                        <span class="text-stone-500 text-sm font-medium">Durasi Pinjam</span>
                        <span class="font-black text-emerald-800 text-base bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">
                            {{ \Carbon\Carbon::parse($transaction->pickup_date)->format('d/m/y') }} <span class="text-emerald-400 mx-1">➜</span> {{ \Carbon\Carbon::parse($transaction->return_date)->format('d/m/y') }}
                        </span>
                    </div>
                </div>

                <div class="bg-stone-50 p-6 sm:p-8 rounded-3xl border border-stone-200 flex flex-col items-center justify-center text-center hover:shadow-md transition-shadow">
                    <svg class="w-14 h-14 text-rose-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-base font-bold text-stone-700 mb-2">Surat Permohonan (PDF)</p>
                    
                    @if($transaction->proposal_file)
                        <a href="{{ asset('storage/' . $transaction->proposal_file) }}" target="_blank" 
                            class="mt-3 w-full sm:w-auto bg-white border-2 border-stone-200 hover:border-rose-400 hover:text-rose-600 text-stone-700 px-8 py-3.5 rounded-xl font-black text-sm transition-all shadow-sm flex items-center justify-center gap-2">
                            Buka & Periksa PDF
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    @else
                        <div class="mt-3 bg-rose-50 px-6 py-2 rounded-lg border border-rose-100">
                            <p class="text-sm font-bold text-rose-600 italic">File tidak dilampirkan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white p-6 sm:p-10 rounded-[2rem] shadow-sm border border-stone-100">
            <h4 class="text-xl sm:text-2xl font-black text-emerald-900 mb-6 sm:mb-8 border-b border-stone-100 pb-4">Tindak Lanjut & Keputusan Admin</h4>
            
            <form action="{{ route('admin.transaction.update', $transaction->id) }}" method="POST" class="space-y-6 sm:space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                    
                    <div>
                        <label class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2.5">Ubah Status</label>
                        <div class="relative">
                            <select name="status" required class="appearance-none w-full border-2 border-stone-200 rounded-2xl px-5 py-4 text-stone-800 bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all cursor-pointer font-bold text-base">
                                <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Menunggu Review</option>
                                <option value="approved" {{ $transaction->status == 'approved' ? 'selected' : '' }}>Setujui Permohonan</option>
                                <option value="active" {{ $transaction->status == 'active' ? 'selected' : '' }}>Alat Sedang Dipakai</option>
                                <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Selesai (Dikembalikan)</option>
                                <option value="rejected" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>Tolak Permohonan</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-stone-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2.5">Konfirmasi Periode Pinjam</label>
                        <div class="w-full border-2 border-stone-100 rounded-2xl px-5 py-4 bg-stone-50/50 text-stone-800 font-black text-base flex items-center justify-between">
                            <span>{{ \Carbon\Carbon::parse($transaction->pickup_date)->format('d M Y') }}</span>
                            <span class="text-stone-300">s/d</span>
                            <span>{{ \Carbon\Carbon::parse($transaction->return_date)->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="flex justify-between items-end mb-2.5">
                        <span class="block text-xs font-bold text-stone-500 uppercase tracking-widest">Catatan / Alasan Admin</span>
                        <span class="text-xs font-semibold text-stone-400 italic bg-stone-100 px-2 py-0.5 rounded">Opsional</span>
                    </label>
                    <textarea name="notes" rows="4" class="w-full border-2 border-stone-200 rounded-2xl px-5 py-4 text-stone-800 bg-stone-50 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-medium text-base" 
                        placeholder="Tuliskan alasan jika permohonan ditolak, atau instruksi khusus kepada petani jika disetujui...">{{ $transaction->notes }}</textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end pt-4 gap-4">
                    <a href="{{ route('admin.transaction.index') }}" class="w-full sm:w-auto px-8 py-4 text-stone-500 font-black hover:bg-stone-100 rounded-xl transition-colors text-center text-base">
                        Kembali
                    </a>
                    <button type="submit" class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-10 py-4 rounded-xl font-black shadow-[0_4px_12px_rgba(5,150,105,0.2)] hover:shadow-[0_6px_16px_rgba(5,150,105,0.3)] transition-all text-base flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Keputusan
                    </button>
                </div>
            </form>
        </div>

    </div>
@endsection