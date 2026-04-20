<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Alsintan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
   public function index(Request $request)
    {
        $query = Transaction::with(['user', 'alsintan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $idSearch = (int) str_replace(['TRX-', 'trx-'], '', $search);
                if ($idSearch > 0) {
                    $q->orWhere('id', $idSearch);
                }
                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('full_name', 'like', "%{$search}%")
                              ->orWhere('nama_kelompok_tani', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'terlama') {
                $query->oldest(); 
            } elseif ($request->sort === 'terdekat') {
                $query->whereIn('status', ['pending', 'approved'])->orderBy('pickup_date', 'asc'); 
            } else {
                $query->latest(); 
            }
        } else {
            $query->latest(); 
        }

        if ($request->filled('date_filter')) {
            $today = Carbon::today();
            if ($request->date_filter === 'hari_ini') {
                $query->where(function($q) use ($today) {
                    $q->whereDate('created_at', $today)
                      ->orWhereDate('updated_at', $today);
                });
            } elseif ($request->date_filter === 'minggu_ini') {
                $query->where(function($q) use ($today) {
                    $q->where('created_at', '>=', $today->copy()->subDays(7))
                      ->orWhere('updated_at', '>=', $today->copy()->subDays(7));
                });
            } elseif ($request->date_filter === 'bulan_ini') {
                $query->where(function($q) use ($today) {
                    $q->whereMonth('created_at', $today->month)
                      ->whereYear('created_at', $today->year);
                });
            }
        }

        $transactions = $query->get();
        return view('admin.transaction.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'alsintan']);
        return view('admin.transaction.show', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,active,returning,completed,rejected',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $alsintan = Alsintan::findOrFail($transaction->alsintan_id);

            if (in_array($request->status, ['approved', 'active']) && !in_array($transaction->status, ['approved', 'active'])) {
                if ($transaction->loan_type === 'baru') {
                    $alsintan->decrement('total_stock', $transaction->qty);
                }
            }

            if ($request->status === 'completed' && in_array($transaction->status, ['approved', 'active'])) {
                $alsintan->increment('total_stock', $transaction->qty);
            }

            if (in_array($transaction->status, ['approved', 'active']) && in_array($request->status, ['rejected', 'pending'])) {
                $alsintan->increment('total_stock', $transaction->qty);
            }

            $transaction->update($validated);
            DB::commit();

            return redirect()->route('admin.transaction.index')->with('success', 'Status diperbarui dan stok telah disesuaikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}