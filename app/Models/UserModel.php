<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'username', 'password', 'role', 'aktif'];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected $validationRules = [
        'nama'     => 'required|min_length[3]|max_length[100]',
        'username' => 'required|alpha_dash|min_length[3]|max_length[30]|is_unique[users.username,id,{id}]',
        'password' => 'required|min_length[8]|max_length[72]',
        'role'     => 'required|in_list[admin,kasir]',
    ];

    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'username' => [
            'required'   => 'Username wajib diisi.',
            'alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah, dan strip.',
            'min_length' => 'Username minimal 3 karakter.',
            'is_unique'  => 'Username sudah dipakai.',
        ],
        'password' => [
            'required'   => 'Password wajib diisi.',
            'min_length' => 'Password minimal 8 karakter.',
            'max_length' => 'Password maksimal 72 karakter.',
        ],
        'role' => [
            'in_list' => 'Role harus admin atau kasir.',
        ],
    ];

    // Validasi jalan lebih dulu pada password asli, baru di-hash di sini
    protected function hashPassword(array $data): array
    {
        if (! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }

        return $data;
    }
}
