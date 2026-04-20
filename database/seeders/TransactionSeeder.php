<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Alsintan;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $petani = User::firstOrCreate(
            ['email' => 'petani_budi@example.com'],
            [
                'full_name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'nama_kelompok_tani' => 'Maju Jaya Sejahtera',
                'address' => 'Desa Tani Makmur RT 01/02',
                'phone_number' => '081234567890'
            ]
        );

        $kategori = Category::firstOrCreate(
            ['name' => 'Traktor Roda 4'], 
            ['type' => 'alsintan']
        );
        
        $alat = Alsintan::firstOrCreate(
            ['name' => 'Traktor Kubota L4018'],
            [
                'category_id' => $kategori->id,
                'total_stock' => 5,
                'maintenance_stock' => 0,
                'condition' => 'ready',
                'description' => 'Traktor roda 4 standar untuk bajak sawah.'
            ]
        );

        $transactions = [
            // 1. Baru - Menunggu Review
            [
                'user_id' => $petani->uid,
                'alsintan_id' => $alat->id,
                'qty' => 1,
                'loan_type' => 'baru',
                'proposal_file' => 'dummy/surat_permohonan_1.pdf', 
                'pickup_date' => Carbon::now()->addDays(2),
                'return_date' => Carbon::now()->addDays(7),
                'status' => 'pending',
                'notes' => null,
            ],
            // 2. Baru - Disetujui
            [
                'user_id' => $petani->uid,
                'alsintan_id' => $alat->id,
                'qty' => 2,
                'loan_type' => 'baru',
                'proposal_file' => 'dummy/surat_permohonan_2.pdf',
                'pickup_date' => Carbon::now()->addDays(5),
                'return_date' => Carbon::now()->addDays(10),
                'status' => 'approved',
                'notes' => 'Surat lengkap. Silakan datang ke kantor pada hari kerja.',
            ],
            // 3. Baru - Ditolak
            [
                'user_id' => $petani->uid,
                'alsintan_id' => $alat->id,
                'qty' => 1,
                'loan_type' => 'baru',
                'proposal_file' => 'dummy/surat_permohonan_3.pdf',
                'pickup_date' => Carbon::now()->addDays(14),
                'return_date' => Carbon::now()->addDays(16),
                'status' => 'rejected',
                'notes' => 'Alat sedang dijadwalkan untuk pemeliharaan.',
            ],
            // 4. PERPANJANGAN - Menunggu Review (Ini yang baru)
            [
                'user_id' => $petani->uid,
                'alsintan_id' => $alat->id,
                'qty' => 1,
                'loan_type' => 'perpanjangan', // Tipe Perpanjangan
                'proposal_file' => 'dummy/surat_permohonan_4.pdf', // Bisa pakai file lama
                'pickup_date' => Carbon::now()->addDays(2), // Tanggal ambil tetap
                'return_date' => Carbon::now()->addDays(14), // Tanggal kembali diperpanjang
                'status' => 'pending', // Kembali ke pending agar di-review Admin
                'notes' => 'Mohon perpanjangan 1 minggu karena cuaca buruk.',
            ]
        ];

        foreach ($transactions as $trx) {
            Transaction::create($trx);
        }
    }
}