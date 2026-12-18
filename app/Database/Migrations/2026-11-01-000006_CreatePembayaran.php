<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembayaran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'transaksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jumlah'       => ['type' => 'INT', 'constraint' => 11],
            'tanggal'      => ['type' => 'DATETIME'],
            'user_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('tanggal');
        $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pembayaran');

        // Pindahkan pembayaran lama (kolom transaksi.bayar) ke tabel baru
        $this->db->query(
            'INSERT INTO pembayaran (transaksi_id, jumlah, tanggal, user_id)
             SELECT id, bayar, tgl_masuk, user_id FROM transaksi WHERE bayar > 0'
        );
    }

    public function down()
    {
        $this->forge->dropTable('pembayaran', true);
    }
}
