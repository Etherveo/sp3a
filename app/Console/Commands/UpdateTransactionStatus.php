<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use Carbon\Carbon;

class UpdateTransactionStatus extends Command
{
    // Nama perintah untuk dijalankan di terminal nanti
    protected $signature = 'transaction:update-status';
    protected $description = 'Otomatis update status transaksi berdasarkan tanggal pinjam dan kembali';

    public function handle()
    {
        $today = Carbon::today();
        $activatedCount = Transaction::where('status', 'approved')
            ->whereDate('pickup_date', '<=', $today)
            ->update(['status' => 'active']);

        $returningCount = Transaction::where('status', 'active')
            ->whereDate('return_date', '<', $today)
            ->update(['status' => 'returning']);

        $this->info("Berhasil! $activatedCount transaksi diaktifkan, $returningCount transaksi masuk masa pengembalian.");
    }
}