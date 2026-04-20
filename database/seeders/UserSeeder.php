<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'full_name' => 'Super Admin Alsintan',
            'email' => 'scavendishcharlize@gmail.com',
            'password' => Hash::make('S8c54+K/HGkkjkroQg7ONA==$QLHVmkhXXBSMHzaYJcLySEOkGnqdC+girl+rwsRon7c='),
            'role' => 'admin',
        ]);
 
        User::create([
            'full_name' => 'Operator Lapangan 01',
            'email' => 'operator@miraiku.com',
            'password' => Hash::make('S8c54+K/HGkkjkroQg7ONA==$QLHVmkhXXBSMHzaYJcLySEOkGnqdC+girl+rwsRon7c='),
            'role' => 'operator',
        ]);
        
        User::create([
            'full_name' => 'Budi Petani',
            'email' => 'hitojin@petani.com',
            'password' => Hash::make('S8c54+K/HGkkjkroQg7ONA==$QLHVmkhXXBSMHzaYJcLySEOkGnqdC+girl+rwsRon7c='),
            'role' => 'user',
            'nama_kelompok_tani' => 'Suka Maju',
        ]);
    }
}