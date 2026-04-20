@extends('layouts.admin')

@section('title', 'Edit Data Alsintan')
@section('header_title', 'Manajemen Inventaris Alat')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-stone-100">
        
        <div class="mb-8 border-b border-stone-100 pb-4 flex justify-between items-center">
            <h3 class="text-2xl font-bold text-emerald-900">Edit Data Alat: {{ $alsintan->name }}</h3>
            <a href="{{ route('admin.alsintan.index') }}" class="text-stone-500 hover:text-emerald-700 font-medium text-sm transition-colors flex items-center gap-1">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('admin.alsintan.update', $alsintan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Kategori Alat <span class="text-rose-500">*</span></label>
                    <select name="category_id" required class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $alsintan->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Nama / Merk Alat <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ $alsintan->name }}" required class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Model / Tipe</label>
                    <input type="text" name="model" value="{{ $alsintan->model }}" class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Total Stok Keseluruhan <span class="text-rose-500">*</span></label>
                    <input type="number" name="total_stock" value="{{ $alsintan->total_stock }}" min="1" required class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-rose-600 mb-2">Stok Rusak / Perawatan <span class="text-rose-500">*</span></label>
                    <input type="number" name="maintenance_stock" value="{{ $alsintan->maintenance_stock }}" min="0" required class="w-full border border-rose-300 rounded-lg px-5 py-3 text-rose-800 bg-rose-50 focus:bg-white focus:ring-2 focus:ring-rose-500 outline-none transition-all">
                    <p class="text-xs text-stone-500 mt-1">Jumlah alat yang tidak bisa dipinjam karena rusak.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-stone-700 mb-2">Status Alat</label>
                    <input type="text" value="{{ strtoupper($alsintan->condition) }}" disabled class="w-full border border-stone-200 rounded-lg px-5 py-3 text-stone-400 bg-stone-100 cursor-not-allowed">
                    <p class="text-xs text-stone-400 mt-1">Status otomatis berubah berdasarkan stok rusak.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Deskripsi & Spesifikasi</label>
                <textarea name="description" rows="4" class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all leading-relaxed">{{ $alsintan->description }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Catatan Kerusakan / Maintenance</label>
                <textarea name="condition_note" rows="2" class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all leading-relaxed" placeholder="Contoh: 1 unit traktor sedang turun mesin di bengkel pusat.">{{ $alsintan->condition_note }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-2">Foto Alat</label>
                @if($alsintan->image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $alsintan->image) }}" class="h-32 rounded-lg border border-stone-200 shadow-sm" alt="Foto Alat">
                        <p class="text-xs text-stone-500 mt-1">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border border-stone-300 rounded-lg px-5 py-3 text-stone-800 bg-stone-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            <div class="flex justify-end pt-6 border-t border-stone-100 space-x-4">
                <a href="{{ route('admin.alsintan.index') }}" class="px-8 py-3 rounded-lg font-bold text-stone-600 bg-stone-200 hover:bg-stone-300 transition-colors">Batal</a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-lg font-bold shadow-md shadow-emerald-200 transition-all">Update Data Alat</button>
            </div>

        </form>
    </div>
@endsection