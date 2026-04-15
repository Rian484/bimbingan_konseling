<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class PeminjamanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id_anggota'      => 1, // Pastikan user dengan ID 1 ada (atau sesuaikan dengan ID user Anda)
                'id_buku'         => 1,
                'tanggal_pinjam'  => Time::now()->subDays(5)->toDateString(),
                'tanggal_kembali' => null, // Masih dipinjam
                'denda'           => 0,
                'created_at'      => Time::now(),
            ],
            [
                'id_anggota'      => 1,
                'id_buku'         => 2,
                'tanggal_pinjam'  => Time::now()->subDays(20)->toDateString(),
                'tanggal_kembali' => Time::now()->subDays(10)->toDateString(), // Sudah kembali
                'denda'           => 5000,
                'created_at'      => Time::now()->subDays(20),
            ],
        ];

        // Insert data
        $this->db->table('peminjaman')->insertBatch($data);
    }
}