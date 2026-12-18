<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table         = 'pelanggan';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'telepon', 'alamat'];

    protected $validationRules = [
        'nama'    => 'required|min_length[3]|max_length[100]',
        'telepon' => 'required|numeric|min_length[9]|max_length[15]',
        'alamat'  => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama pelanggan wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'telepon' => [
            'required'   => 'Nomor telepon wajib diisi.',
            'numeric'    => 'Nomor telepon hanya boleh angka.',
            'min_length' => 'Nomor telepon minimal 9 digit.',
            'max_length' => 'Nomor telepon maksimal 15 digit.',
        ],
    ];
}
