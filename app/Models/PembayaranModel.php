<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = ['transaksi_id', 'jumlah', 'tanggal', 'user_id'];
}
