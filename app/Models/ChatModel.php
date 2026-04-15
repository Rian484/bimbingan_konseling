<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatModel extends Model
{
    protected $table            = 'chats';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['sender_id', 'sender_role', 'receiver_id', 'receiver_role', 'message', 'category', 'attachment_url', 'attachment_name', 'is_read', 'reply_to'];
    protected $useTimestamps    = true;
    protected $updatedField     = 'updated_at';
}