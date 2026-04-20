<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alsintan;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlsintanController extends Controller
{
public function index(Request $request)
    {
        // 1. Mulai Query: Ambil relasi kategori dan hitung jumlah alat yang sedang "bertugas"
        // PENYESUAIAN: Alias diubah menjadi 'stok_terpakai' agar terbaca oleh file Blade
        $query = Alsintan::with(['category'])
            ->withSum(['transactions as stok_terpakai' => function($q) {
                $q->whereIn('status', ['approved', 'active', 'returning']);
            }], 'qty');

        // 2. Logika PENCARIAN
        // PENYESUAIAN: Dibungkus closure function() agar orWhere tidak merusak filter lain, 
        // dan diganti mencari 'model' alih-alih 'description'
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%"); 
            });
        }

        // 3. Logika FILTER KATEGORI
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 4. Logika FILTER KONDISI
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // 5. Logika SORTING
        if ($request->filled('sort')) {
            if ($request->sort === 'stok_banyak') {
                $query->orderBy('total_stock', 'desc');
            } elseif ($request->sort === 'stok_sedikit') {
                $query->orderBy('total_stock', 'asc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $alsintans = $query->get();
        $categories = Category::orderBy('name', 'asc')->get(); 

        return view('admin.alsintan.index', compact('alsintans', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('type', 'alsintan')->get();
        return view('admin.alsintan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'total_stock' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('alsintan_images', 'public');
            $validated['image'] = $imagePath;
        }

        Alsintan::create($validated);

        return redirect()->route('admin.alsintan.index')
                         ->with('success', 'Data alat pertanian berhasil ditambahkan ke sistem.');
    }

    public function edit(Alsintan $alsintan)
    {
        $categories = Category::where('type', 'alsintan')->get();
        return view('admin.alsintan.edit', compact('alsintan', 'categories'));
    }

    public function update(Request $request, Alsintan $alsintan)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'total_stock' => 'required|integer|min:1',
            'maintenance_stock' => 'required|integer|min:0|lte:total_stock',
            'description' => 'nullable|string',
            'condition_note' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($alsintan->image) {
                Storage::disk('public')->delete($alsintan->image);
            }
            $validated['image'] = $request->file('image')->store('alsintan_images', 'public');
        }

        if ($request->maintenance_stock >= $request->total_stock) {
            $validated['condition'] = 'broken'; 
        } elseif ($request->maintenance_stock > 0) {
            $validated['condition'] = 'maintenance'; 
        } else {
            $validated['condition'] = 'ready'; 
        }

        $alsintan->update($validated);

        return redirect()->route('admin.alsintan.index')
                        ->with('success', 'Data inventaris berhasil diperbarui dan status stok telah disesuaikan.');
    }

public function destroy(Alsintan $alsintan)
    {
        try {
            $imagePath = $alsintan->image;

            $alsintan->delete();
            
            if ($imagePath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }

            return redirect()->route('admin.alsintan.index')
                             ->with('success', 'Data alat/mesin beserta gambarnya berhasil dihapus dari inventaris.');
                             
        } catch (\Exception $e) {
            return redirect()->back()
                             ->with('error', 'Gagal menghapus alat. Pastikan alat ini tidak sedang dalam status peminjaman aktif.');
        }
    }
}