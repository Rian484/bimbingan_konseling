<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'   => 'guru@gmail.com',
            'password'   => password_hash('guru123', PASSWORD_DEFAULT),
            'nama'       => 'Guru BK Sekolah',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Insert data ke tabel guru
        $this->db->table('guru')->insert($data);
    }
}