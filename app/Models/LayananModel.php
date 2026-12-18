<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model
{
    protected $table         = 'layanan';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama_layanan', 'harga', 'satuan'];

    protected $validationRules = [
        'nama_layanan' => 'required|min_length[3]|max_length[100]',
        'harga'        => 'required|integer|greater_than[0]',
        'satuan'       => 'required|in_list[kg,pcs]',
    ];

    protected $validationMessages = [
        'nama_layanan' => [
            'required'   => 'Nama layanan wajib diisi.',
            'min_length' => 'Nama layanan minimal 3 karakter.',
        ],
        'harga' => [
            'required'     => 'Harga wajib diisi.',
            'integer'      => 'Harga harus berupa angka.',
            'greater_than' => 'Harga harus lebih dari 0.',
        ],
        'satuan' => [
            'in_list' => 'Satuan harus kg atau pcs.',
        ],
    ];
}
