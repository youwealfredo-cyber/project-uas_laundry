<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    public function index()
    {
        [$dari, $sampai] = $this->rentang();
        $awal  = $dari . ' 00:00:00';
        $akhir = $sampai . ' 23:59:59';
        $db    = \Config\Database::connect();

        // Ringkasan order yang MASUK pada periode ini
        $ringkas = $db->table('transaksi')
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet, COALESCE(SUM(bayar), 0) AS terbayar')
            ->where('tgl_masuk >=', $awal)
            ->where('tgl_masuk <=', $akhir)
            ->get()->getRowArray();

        // Uang yang DITERIMA pada periode ini (termasuk pelunasan order lama)
        $kas = $db->table('pembayaran')
            ->select('COALESCE(SUM(jumlah), 0) AS kas')
            ->where('tanggal >=', $awal)
            ->where('tanggal <=', $akhir)
            ->get()->getRowArray();

        $perHari = $db->table('transaksi')
            ->select('DATE(tgl_masuk) AS tgl, COUNT(*) AS jumlah, SUM(total) AS omzet')
            ->where('tgl_masuk >=', $awal)
            ->where('tgl_masuk <=', $akhir)
            ->groupBy('DATE(tgl_masuk)')
            ->get()->getResultArray();

        $kasHari = $db->table('pembayaran')
            ->select('DATE(tanggal) AS tgl, SUM(jumlah) AS kas')
            ->where('tanggal >=', $awal)
            ->where('tanggal <=', $akhir)
            ->groupBy('DATE(tanggal)')
            ->get()->getResultArray();

        // Gabungkan: hari yang hanya ada pelunasan (tanpa order baru) tetap tampil
        $hari = [];
        foreach ($perHari as $r) {
            $hari[$r['tgl']] = ['tgl' => $r['tgl'], 'jumlah' => (int) $r['jumlah'], 'omzet' => (int) $r['omzet'], 'kas' => 0];
        }
        foreach ($kasHari as $r) {
            $hari[$r['tgl']] ??= ['tgl' => $r['tgl'], 'jumlah' => 0, 'omzet' => 0, 'kas' => 0];
            $hari[$r['tgl']]['kas'] = (int) $r['kas'];
        }
        ksort($hari);

        $perLayanan = $db->table('detail_transaksi d')
            ->select('d.nama_layanan, d.satuan, SUM(d.qty) AS qty, SUM(d.subtotal) AS omzet')
            ->join('transaksi t', 't.id = d.transaksi_id')
            ->where('t.tgl_masuk >=', $awal)
            ->where('t.tgl_masuk <=', $akhir)
            ->groupBy('d.nama_layanan, d.satuan')
            ->orderBy('omzet', 'DESC')
            ->get()->getResultArray();

        return view('laporan/index', [
            'dari'       => $dari,
            'sampai'     => $sampai,
            'ringkas'    => $ringkas,
            'kas'        => (int) $kas['kas'],
            'hari'       => array_values($hari),
            'perLayanan' => $perLayanan,
        ]);
    }

    public function export()
    {
        [$dari, $sampai] = $this->rentang();
        $db = \Config\Database::connect();

        $rows = $db->table('transaksi t')
            ->select('t.no_nota, t.tgl_masuk, p.nama, p.telepon, t.total, t.bayar, t.status')
            ->join('pelanggan p', 'p.id = t.pelanggan_id')
            ->where('t.tgl_masuk >=', $dari . ' 00:00:00')
            ->where('t.tgl_masuk <=', $sampai . ' 23:59:59')
            ->orderBy('t.id', 'ASC')
            ->get()->getResultArray();

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        fputcsv($fh, ['No. Nota', 'Tanggal Masuk', 'Pelanggan', 'Telepon', 'Total', 'Dibayar', 'Sisa', 'Status'], ';', '"', '');

        foreach ($rows as $r) {
            fputcsv($fh, [
                $r['no_nota'],
                $r['tgl_masuk'],
                $this->aman($r['nama']),
                $this->aman($r['telepon']),
                $r['total'],
                $r['bayar'],
                $r['total'] - $r['bayar'],
                TransaksiModel::STATUS[$r['status']],
            ], ';', '"', '');
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-' . $dari . '_' . $sampai . '.csv"')
            ->setBody($csv);
    }

    // Ambil rentang tanggal dari URL, pakai default kalau tidak valid
    private function rentang(): array
    {
        $dari   = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');

        if (! $this->tanggalValid($dari)) {
            $dari = date('Y-m-01');
        }
        if (! $this->tanggalValid($sampai)) {
            $sampai = date('Y-m-d');
        }
        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari, $sampai];
    }

    private function tanggalValid($tgl): bool
    {
        if (! is_string($tgl)) {
            return false;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $tgl);

        return $dt && $dt->format('Y-m-d') === $tgl;
    }

    // Cegah CSV injection: sel yang diawali = + - @ dianggap rumus oleh Excel
    private function aman($nilai): string
    {
        $nilai = (string) $nilai;

        return preg_match('/^[=+\-@\t\r]/', $nilai) ? "'" . $nilai : $nilai;
    }
}
