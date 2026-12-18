<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_nota'      => ['type' => 'VARCHAR', 'constraint' => 25],
            'pelanggan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'tgl_masuk'    => ['type' => 'DATETIME'],
            'tgl_selesai'  => ['type' => 'DATE', 'null' => true],
            'total'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'bayar'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'       => ['type' => 'ENUM', 'constraint' => ['diterima', 'dicuci', 'selesai', 'diambil'], 'default' => 'diterima'],
            'catatan'      => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('no_nota');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('pelanggan_id', 'pelanggan', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi', true);
    }
}
