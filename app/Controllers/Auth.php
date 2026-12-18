<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('dashboard');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // Sengaja tidak memakai withInput() agar password tidak ikut tersimpan di session
        if ($username === '' || $password === '') {
            return redirect()->back()->with('error', 'Username dan password wajib diisi.')->with('username', $username);
        }

        $throttler = service('throttler');

        if ($throttler->check('login_' . md5($this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->back()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.')
                ->with('username', $username);
        }

        $user = (new UserModel())->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Username atau password salah.')->with('username', $username);
        }

        if ((int) $user['aktif'] !== 1) {
            return redirect()->back()->with('error', 'Akun tidak aktif. Hubungi admin.')->with('username', $username);
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => (int) $user['id'],
            'nama'      => $user['nama'],
            'username'  => $user['username'],
            'role'      => $user['role'],
        ]);

        return redirect()->to('dashboard')->with('success', 'Selamat datang, ' . $user['nama'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login');
    }

    // Form ganti password sendiri
    public function password()
    {
        return view('auth/password');
    }

    public function updatePassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[8]|max_length[72]',
            'konfirmasi'    => 'required|matches[password_baru]',
        ];

        $messages = [
            'password_lama' => ['required' => 'Password lama wajib diisi.'],
            'password_baru' => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 8 karakter.',
                'max_length' => 'Password baru maksimal 72 karakter.',
            ],
            'konfirmasi' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi tidak sama dengan password baru.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->find(session()->get('user_id'));

        if (! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('errors', ['password_lama' => 'Password lama salah.']);
        }

        $model->update($user['id'], ['password' => $this->request->getPost('password_baru')]);
        session()->regenerate();

        return redirect()->to('dashboard')->with('success', 'Password berhasil diganti.');
    }
}
