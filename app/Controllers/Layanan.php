<?php

namespace App\Controllers;

use App\Models\LayananModel;

class Layanan extends BaseController
{
    protected LayananModel $layananModel;

    public function __construct()
    {
        $this->layananModel = new LayananModel();
    }

    public function index()
    {
        return view('layanan/index', [
            'layanan' => $this->layananModel->orderBy('id', 'DESC')->paginate(10),
            'pager'   => $this->layananModel->pager,
        ]);
    }

    public function create()
    {
        return view('layanan/form', [
            'title'   => 'Tambah Layanan',
            'action'  => base_url('layanan/store'),
            'layanan' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost(['nama_layanan', 'harga', 'satuan']);

        if (! $this->layananModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->layananModel->errors());
        }

        return redirect()->to('layanan')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = $this->layananModel->find($id);

        if (! $layanan) {
            return redirect()->to('layanan')->with('error', 'Data tidak ditemukan.');
        }

        return view('layanan/form', [
            'title'   => 'Edit Layanan',
            'action'  => base_url('layanan/update/' . $id),
            'layanan' => $layanan,
        ]);
    }

    public function update($id)
    {
        $data = $this->request->getPost(['nama_layanan', 'harga', 'satuan']);

        if (! $this->layananModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->layananModel->errors());
        }

        return redirect()->to('layanan')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->layananModel->delete($id);

        return redirect()->to('layanan')->with('success', 'Layanan berhasil dihapus.');
    }
}
