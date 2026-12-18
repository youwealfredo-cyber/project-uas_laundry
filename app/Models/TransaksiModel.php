<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'no_nota', 'pelanggan_id', 'user_id', 'tgl_masuk', 'tgl_selesai',
        'total', 'bayar', 'status', 'catatan',
    ];

    // Urutan status = urutan alur kerja
    public const STATUS = [
        'diterima' => 'Diterima',
        'dicuci'   => 'Dicuci',
        'selesai'  => 'Selesai',
        'diambil'  => 'Diambil',
    ];

    // Format: LDR-20261029-0001 (urutan reset tiap hari)
    public function generateNota(): string
    {
        $prefix = 'LDR-' . date('Ymd') . '-';

        $last = $this->like('no_nota', $prefix, 'after')
                     ->orderBy('no_nota', 'DESC')
                     ->first();

        $urut = $last ? ((int) substr($last['no_nota'], -4)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
