<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Incident;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;

class IncidentSeeder extends Seeder
{
    public function run()
    {
        $transaksi = Transaction::with('alsintan')->first();

        if (!$transaksi) {
            $this->command->error("Gagal: Tidak ada data Transaksi. Silakan buat transaksi dummy dulu atau jalankan TransactionSeeder.");
            return;
        }

        $petani_id = $transaksi->user_id;
        $alat_id = $transaksi->alsintan_id;

        Incident::truncate();

        $incidents = [
            [
                'user_id' => $petani_id,
                'category' => 'alat_rusak',
                'alsintan_id' => $alat_id,
                'transaction_id' => $transaksi->id, // INI KUNCINYA!
                'qty' => 1,
                'description' => "Ban traktor sebelah kiri bocor terkena paku saat saya sedang membajak di sawah blok utara. Mohon segera dikirimkan teknisi.",
                'status' => 'pending',
                'admin_reply' => null,
                'created_at' => Carbon::now()->subHours(2),
            ],

            [
                'user_id' => $petani_id,
                'category' => 'alat_rusak',
                'alsintan_id' => $alat_id,
                'transaction_id' => $transaksi->id, // INI KUNCINYA!
                'qty' => 1,
                'description' => "Mesin sempat overheat dan mati total setelah dipakai 4 jam non-stop.",
                'status' => 'resolved',
                'admin_reply' => "Teknisi sudah datang dan mengganti oli serta membersihkan filter radiator. Alat sudah bisa digunakan kembali, mohon perhatikan jam istirahat mesin.",
                'created_at' => Carbon::now()->subDays(3),
            ],

            [
                'user_id' => $petani_id,
                'category' => 'bug_sistem',
                'alsintan_id' => null,
                'transaction_id' => null, // KOSONG KARENA INI LAPORAN UMUM
                'qty' => null,
                'description' => "Pak admin, saya mau upload KTP di profil kok selalu gagal dan muncul tulisan 'File format not supported' padahal formatnya sudah JPG.",
                'status' => 'reviewed',
                'admin_reply' => "Baik Pak, tim IT kami sedang mengecek limitasi ukuran file di server. Sementara Bapak bisa kirim fotonya lewat WhatsApp dinas.",
                'created_at' => Carbon::now()->subDays(1),
            ],

            [
                'user_id' => $petani_id,
                'category' => 'masalah_permohonan',
                'alsintan_id' => null,
                'transaction_id' => null, // KOSONG KARENA BARU NANYA
                'qty' => null,
                'description' => "Kalau saya mau pinjam pompa air tapi untuk kelompok tani desa sebelah apakah persyaratannya berbeda dengan peminjaman individu?",
                'status' => 'pending',
                'admin_reply' => null,
                'created_at' => Carbon::now()->subHours(5),
            ],
        ];

        foreach ($incidents as $data) {
            Incident::create($data);
        }

        $this->command->info("Seeder Insiden berhasil! Relasi Transaksi ID sudah tertanam dengan sempurna.");
    }
}