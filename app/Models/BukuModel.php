<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['judul', 'deskripsi', 'penulis', 'penerbit', 'tahun_terbit', 'kategori', 'stok', 'cover'];
    protected $useTimestamps    = true;
}