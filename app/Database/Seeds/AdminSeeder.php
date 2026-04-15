<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1. Hapus data admin lama (baik username 'admin' atau 'admin@gmail.com') untuk menghindari duplikat/error
        $this->db->table('admins')->where('username', 'admin')->delete();
        $this->db->table('admins')->where('username', 'admin@gmail.com')->delete();

        $data = [
            'username' => 'admin', 
            'password' => password_hash('admin123', PASSWORD_DEFAULT), // Password: admin123
            'nama'     => 'Administrator Utama',
        ];

        // Insert data ke tabel admins
        $this->db->table('admins')->insert($data);
    }
}