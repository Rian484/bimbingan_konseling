<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table            = 'guru';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['username', 'password', 'nama', 'kelas_binaan'];
    protected $useTimestamps    = true;
}