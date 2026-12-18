<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new UserModel();

        if ($model->where('role', 'admin')->countAllResults() > 0) {
            CLI::write('Admin sudah ada, seeder dilewati.', 'yellow');

            return;
        }

        $password = 'LaundryAdmin2026'; // ganti dengan yang Anda mau

        $id = $model->insert([
            'nama'     => 'Administrator',
            'username' => 'admin',
            'password' => $password,
            'role'     => 'admin',
            'aktif'    => 1,
        ]);

        if (! $id) {
            CLI::error(implode(', ', $model->errors()));

            return;
        }

        CLI::write('Admin dibuat.  Username: admin   Password: ' . $password, 'green');
        CLI::write('Catat sekarang, password ini tidak ditampilkan lagi. Ganti setelah login.', 'yellow');
    }
}
