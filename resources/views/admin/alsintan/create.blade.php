@extends('layouts.admin')

@section('title', 'Tambah Alsintan Baru')
@section('header_title', 'Manajemen Inventaris Alat')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-stone-100">
        
        <div class="mb-8 border-b border-stone-100 pb-4 flex justify-between items-center">
            <h3 class="text-2xl font-bold text-emerald-900">Tambah Data Alsintan</h3>
            <a href="{{ route('admin.alsintan.index') }}" class="text-stone-500 hover:text-emerald-700 font-medium text-sm transition-colors flex items-center gap-1">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <form action="{{ route('admin.alsintan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Kategori Alat <span class="text-rose-500">*</span></label>
                    <select name="category_id" required 
                        class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all appearance-none cursor-pointer">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Nama / Merk Alat <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required 
                        class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" 
                        placeholder="Contoh: Traktor Kubota L4018">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Model / Tipe <span class="text-stone-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="model" 
                        class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" 
                        placeholder="Contoh: L4018-VN">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Total Stok (Unit) <span class="text-rose-500">*</span></label>
                    <input type="number" name="total_stock" min="1" required 
                        class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all" 
                        placeholder="Contoh: 5">
                </div>

            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Deskripsi & Spesifikasi <span class="text-stone-400 font-normal">(Opsional)</span></label>
                <textarea name="description" rows="4" 
                    class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all leading-relaxed" 
                    placeholder="Tuliskan spesifikasi, panduan, atau keterangan tambahan alat di sini..."></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Foto Alat <span class="text-stone-400 font-normal">(Opsional)</span></label>
                <input type="file" name="image" accept="image/*" 
                    class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all 
                    file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="text-xs text-stone-500 mt-2">Format yang didukung: JPG, PNG, JPEG. Ukuran maksimal 2MB.</p>
            </div>

            <div class="flex justify-end pt-6 border-t border-stone-100 space-x-4">
                <a href="{{ route('admin.alsintan.index') }}" 
                    class="px-8 py-3 rounded-lg font-bold text-stone-600 bg-stone-200 hover:bg-stone-300 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-bold transition-colors shadow-md shadow-emerald-200">
                    Simpan Data Alat
                </button>
            </div>

        </form>
    </div>
@endsection