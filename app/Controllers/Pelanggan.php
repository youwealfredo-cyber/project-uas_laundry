<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\TransaksiModel;

class Pelanggan extends BaseController
{
    protected PelangganModel $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $this->pelangganModel;
        if ($keyword !== '') {
            $builder = $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('telepon', $keyword)
                ->groupEnd();
        }

        return view('pelanggan/index', [
            'pelanggan' => $builder->orderBy('id', 'DESC')->paginate(10),
            'pager'     => $this->pelangganModel->pager,
            'keyword'   => $keyword,
        ]);
    }

    public function create()
    {
        return view('pelanggan/form', [
            'title'     => 'Tambah Pelanggan',
            'action'    => base_url('pelanggan/store'),
            'pelanggan' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost(['nama', 'telepon', 'alamat']);

        if (! $this->pelangganModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->pelangganModel->errors());
        }

        return redirect()->to('pelanggan')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pelanggan = $this->pelangganModel->find($id);

        if (! $pelanggan) {
            return redirect()->to('pelanggan')->with('error', 'Data tidak ditemukan.');
        }

        return view('pelanggan/form', [
            'title'     => 'Edit Pelanggan',
            'action'    => base_url('pelanggan/update/' . $id),
            'pelanggan' => $pelanggan,
        ]);
    }

    public function update($id)
    {
        $data = $this->request->getPost(['nama', 'telepon', 'alamat']);

        if (! $this->pelangganModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->pelangganModel->errors());
        }

        return redirect()->to('pelanggan')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $dipakai = (new TransaksiModel())->where('pelanggan_id', $id)->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to('pelanggan')
                ->with('error', 'Pelanggan ini punya riwayat transaksi, tidak bisa dihapus.');
        }

        $this->pelangganModel->delete($id);

        return redirect()->to('pelanggan')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
