<?php

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $model = new TransaksiModel();
        $awal  = date('Y-m-d') . ' 00:00:00';
        $akhir = date('Y-m-d') . ' 23:59:59';

        $kas = (new PembayaranModel())->selectSum('jumlah')
            ->where('tanggal >=', $awal)
            ->where('tanggal <=', $akhir)
            ->first();

        return view('dashboard/index', [
            'orderHariIni' => $model->where('tgl_masuk >=', $awal)->where('tgl_masuk <=', $akhir)->countAllResults(),
            'diproses'     => $model->whereIn('status', ['diterima', 'dicuci'])->countAllResults(),
            'siapDiambil'  => $model->where('status', 'selesai')->countAllResults(),
            'pendapatan'   => (int) ($kas['jumlah'] ?? 0),
        ]);
    }
}
