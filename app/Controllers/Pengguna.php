<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pengguna extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('pengguna/index', [
            'users' => $this->userModel->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('pengguna/form', [
            'title'  => 'Tambah Pengguna',
            'action' => base_url('pengguna/store'),
            'user'   => null,
        ]);
    }

    public function store()
    {
        $data          = $this->request->getPost(['nama', 'username', 'password', 'role']);
        $data['aktif'] = 1;

        if (! $this->userModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        return redirect()->to('pengguna')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('pengguna/form', [
            'title'  => 'Edit Pengguna',
            'action' => base_url('pengguna/update/' . $id),
            'user'   => $user,
        ]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('pengguna')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data          = $this->request->getPost(['nama', 'username', 'password', 'role']);
        $data['aktif'] = $this->request->getPost('aktif') ? 1 : 0;

        // Password kosong = tidak diganti
        if ($data['password'] === null || $data['password'] === '') {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan atau menonaktifkan akunnya sendiri
        // (field disabled tidak ikut terkirim, jadi nilainya diambil dari database)
        if ((int) $id === (int) session()->get('user_id')) {
            $data['role']  = $user['role'];
            $data['aktif'] = 1;
        }

        $data['id'] = $id; // dipakai placeholder {id} pada aturan is_unique

        if (! $this->userModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        return redirect()->to('pengguna')->with('success', 'Pengguna berhasil diperbarui.');
    }
}
