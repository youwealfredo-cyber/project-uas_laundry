<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTransaksiModel extends Model
{
    protected $table         = 'detail_transaksi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'transaksi_id', 'layanan_id', 'nama_layanan', 'harga', 'satuan', 'qty', 'subtotal',
    ];
}
