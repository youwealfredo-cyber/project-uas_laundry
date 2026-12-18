<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'transaksi_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'layanan_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'nama_layanan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga'        => ['type' => 'INT', 'constraint' => 11],
            'satuan'       => ['type' => 'VARCHAR', 'constraint' => 10],
            'qty'          => ['type' => 'DECIMAL', 'constraint' => '8,2'],
            'subtotal'     => ['type' => 'INT', 'constraint' => 11],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('layanan_id', 'layanan', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('detail_transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('detail_transaksi', true);
    }
}
