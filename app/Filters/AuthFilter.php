<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pastikan akun masih ada dan aktif, dan role-nya selalu yang terbaru
        $user = (new UserModel())->find($session->get('user_id'));

        if (! $user || (int) $user['aktif'] !== 1) {
            $session->remove(['logged_in', 'user_id', 'nama', 'username', 'role']);

            return redirect()->to('login')->with('error', 'Akun Anda tidak aktif.');
        }

        $session->set(['role' => $user['role'], 'nama' => $user['nama']]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
