<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddContactFields extends Migration
{
    public function up()
    {
        // Add anggota_id column
        if (!$this->db->fieldExists('anggota_id', 'contacts')) {
            $this->forge->addColumn('contacts', [
                'anggota_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true, // Allow null if contact can be sent by non-logged in users
                    'after'      => 'message',
                ],
            ]);
        }

        // Add reply_message column
        if (!$this->db->fieldExists('reply_message', 'contacts')) {
            $this->forge->addColumn('contacts', [
                'reply_message' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'anggota_id',
                ],
            ]);
        }

        // Add replied_at column
        if (!$this->db->fieldExists('replied_at', 'contacts')) {
            $this->forge->addColumn('contacts', [
                'replied_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'reply_message',
                ],
            ]);
        }
    }

    public function down()
    {
        // Drop the columns if the migration is rolled back
        $this->forge->dropColumn('contacts', 'anggota_id');
        $this->forge->dropColumn('contacts', 'reply_message');
        $this->forge->dropColumn('contacts', 'replied_at');
    }
}