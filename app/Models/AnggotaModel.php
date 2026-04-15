<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nisn', 'password', 'nama_lengkap', 'kelas', 'jurusan', 'no_telp', 'alamat', 'email'];
    protected $useTimestamps    = true;
}