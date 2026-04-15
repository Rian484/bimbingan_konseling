<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table            = 'contacts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama', 'jurusan', 'subject', 'message', 'anggota_id', 'reply_message', 'replied_at'];
    protected $useTimestamps    = true;
}