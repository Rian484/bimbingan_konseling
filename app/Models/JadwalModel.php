<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal_konseling';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['anggota_id', 'admin_id', 'guru_id', 'tanggal', 'jam', 'topik', 'keluhan', 'status', 'pesan_guru', 'alasan_batal'];
    protected $useTimestamps    = true;
}