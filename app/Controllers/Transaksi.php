<?php

namespace App\Controllers;

use App\Models\DetailTransaksiModel;
use App\Models\LayananModel;
use App\Models\PelangganModel;
use App\Models\PembayaranModel;
use App\Models\TransaksiModel;

class Transaksi extends BaseController
{
    protected TransaksiModel $transaksiModel;
    protected DetailTransaksiModel $detailModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->detailModel    = new DetailTransaksiModel();
    }

    // Daftar transaksi + filter status + pencarian
    public function index()
    {
        $status  = (string) $this->request->getGet('status');
        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $this->transaksiModel
            ->select('transaksi.*, pelanggan.nama')
            ->join('pelanggan', 'pelanggan.id = transaksi.pelanggan_id');

        if (array_key_exists($status, TransaksiModel::STATUS)) {
            $builder->where('transaksi.status', $status);
        } else {
            $status = '';
        }

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('transaksi.no_nota', $keyword)
                ->orLike('pelanggan.nama', $keyword)
                ->groupEnd();
        }

        return view('transaksi/index', [
            'transaksi' => $builder->orderBy('transaksi.id', 'DESC')->paginate(10),
            'pager'     => $this->transaksiModel->pager,
            'status'    => $status,
            'keyword'   => $keyword,
        ]);
    }

    // Form order baru
    public function create()
    {
        return view('transaksi/create', [
            'pelanggan' => (new PelangganModel())->orderBy('nama', 'ASC')->findAll(),
            'layanan'   => (new LayananModel())->orderBy('nama_layanan', 'ASC')->findAll(),
        ]);
    }

    // Simpan order
    public function store()
    {
        $rules = [
            'pelanggan_id'       => 'required|is_not_unique[pelanggan.id]',
            'tgl_selesai'        => 'permit_empty|valid_date[Y-m-d]',
            'bayar'              => 'permit_empty|numeric|greater_than_equal_to[0]',
            'items'              => 'required',
            'items.*.layanan_id' => 'required|is_not_unique[layanan.id]',
            'items.*.qty'        => 'required|numeric|greater_than[0]',
        ];

        $messages = [
            'pelanggan_id' => [
                'required'      => 'Pelanggan wajib dipilih.',
                'is_not_unique' => 'Pelanggan tidak valid.',
            ],
            'items' => [
                'required' => 'Tambahkan minimal satu layanan.',
            ],
            'items.*.layanan_id' => [
                'required'      => 'Layanan wajib dipilih di setiap baris.',
                'is_not_unique' => 'Ada layanan yang tidak valid.',
            ],
            'items.*.qty' => [
                'required'     => 'Jumlah wajib diisi di setiap baris.',
                'numeric'      => 'Jumlah harus berupa angka.',
                'greater_than' => 'Jumlah harus lebih dari 0.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $items = $this->request->getPost('items');

        // Ambil harga asli dari database, bukan dari form
        $layananRows = (new LayananModel())->whereIn('id', array_column($items, 'layanan_id'))->findAll();
        $layananMap  = array_column($layananRows, null, 'id');

        $total   = 0;
        $details = [];

        foreach ($items as $item) {
            $l        = $layananMap[$item['layanan_id']];
            $qty      = (float) $item['qty'];
            $subtotal = (int) round($l['harga'] * $qty);
            $total   += $subtotal;

            $details[] = [
                'layanan_id'   => $l['id'],
                'nama_layanan' => $l['nama_layanan'],
                'harga'        => $l['harga'],
                'satuan'       => $l['satuan'],
                'qty'          => $qty,
                'subtotal'     => $subtotal,
            ];
        }

        $bayar = (int) ($this->request->getPost('bayar') ?: 0);

        if ($bayar > $total) {
            return redirect()->back()->withInput()
                ->with('errors', ['bayar' => 'Pembayaran melebihi total tagihan.']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $transaksiId = $this->transaksiModel->insert([
            'no_nota'      => $this->transaksiModel->generateNota(),
            'pelanggan_id' => $this->request->getPost('pelanggan_id'),
            'user_id'      => session()->get('user_id'),
            'tgl_masuk'    => date('Y-m-d H:i:s'),
            'tgl_selesai'  => $this->request->getPost('tgl_selesai') ?: null,
            'total'        => $total,
            'bayar'        => $bayar,
            'status'       => 'diterima',
            'catatan'      => $this->request->getPost('catatan'),
        ]);

        foreach ($details as &$d) {
            $d['transaksi_id'] = $transaksiId;
        }
        unset($d);

        $this->detailModel->insertBatch($details);

        if ($bayar > 0) {
            (new PembayaranModel())->insert([
                'transaksi_id' => $transaksiId,
                'jumlah'       => $bayar,
                'tanggal'      => date('Y-m-d H:i:s'),
                'user_id'      => session()->get('user_id'),
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('errors', ['db' => 'Transaksi gagal disimpan. Coba lagi.']);
        }

        return redirect()->to('transaksi/detail/' . $transaksiId)
            ->with('success', 'Order berhasil dibuat.');
    }

    // Halaman detail
    public function detail($id)
    {
        $transaksi = $this->ambilTransaksi($id);

        if (! $transaksi) {
            return redirect()->to('transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('transaksi/detail', [
            'transaksi'  => $transaksi,
            'items'      => $this->detailModel->where('transaksi_id', $id)->findAll(),
            'pembayaran' => (new PembayaranModel())->where('transaksi_id', $id)->orderBy('tanggal', 'ASC')->findAll(),
            'waUrl'      => $this->linkWhatsapp($transaksi),
        ]);
    }

    // Halaman nota untuk dicetak
    public function nota($id)
    {
        $transaksi = $this->ambilTransaksi($id);

        if (! $transaksi) {
            return redirect()->to('transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('transaksi/nota', [
            'transaksi' => $transaksi,
            'items'     => $this->detailModel->where('transaksi_id', $id)->findAll(),
        ]);
    }

    // Naikkan status satu langkah
    public function updateStatus($id)
    {
        $transaksi = $this->transaksiModel->find($id);

        if (! $transaksi) {
            return redirect()->to('transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        $urutan = array_keys(TransaksiModel::STATUS);
        $idx    = array_search($transaksi['status'], $urutan, true);

        if ($idx === count($urutan) - 1) {
            return redirect()->back()->with('error', 'Transaksi ini sudah selesai diproses.');
        }

        $next = $urutan[$idx + 1];

        if ($next === 'diambil' && $transaksi['bayar'] < $transaksi['total']) {
            return redirect()->back()->with('error', 'Lunasi tagihan dulu sebelum cucian diambil.');
        }

        $this->transaksiModel->update($id, ['status' => $next]);

        return redirect()->back()->with('success', 'Status diubah menjadi ' . TransaksiModel::STATUS[$next] . '.');
    }

    // Catat pembayaran / pelunasan
    public function bayar($id)
    {
        $transaksi = $this->transaksiModel->find($id);

        if (! $transaksi) {
            return redirect()->to('transaksi')->with('error', 'Transaksi tidak ditemukan.');
        }

        $jumlah = (int) $this->request->getPost('jumlah');
        $sisa   = $transaksi['total'] - $transaksi['bayar'];

        if ($jumlah <= 0) {
            return redirect()->back()->with('error', 'Jumlah pembayaran harus lebih dari 0.');
        }

        if ($jumlah > $sisa) {
            return redirect()->back()->with('error', 'Jumlah melebihi sisa tagihan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        (new PembayaranModel())->insert([
            'transaksi_id' => $id,
            'jumlah'       => $jumlah,
            'tanggal'      => date('Y-m-d H:i:s'),
            'user_id'      => session()->get('user_id'),
        ]);
        $this->transaksiModel->update($id, ['bayar' => $transaksi['bayar'] + $jumlah]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Pembayaran gagal dicatat. Coba lagi.');
        }

        return redirect()->back()->with('success', 'Pembayaran dicatat.');
    }

    private function ambilTransaksi($id): ?array
    {
        return $this->transaksiModel
            ->select('transaksi.*, pelanggan.nama, pelanggan.telepon, pelanggan.alamat')
            ->join('pelanggan', 'pelanggan.id = transaksi.pelanggan_id')
            ->find($id);
    }

    private function linkWhatsapp(array $t): string
    {
        // 0812xxx -> 62812xxx
        $no = preg_replace('/\D/', '', $t['telepon']);
        if (str_starts_with($no, '0')) {
            $no = '62' . substr($no, 1);
        }

        $sisa  = $t['total'] - $t['bayar'];
        $baris = [
            'Halo ' . $t['nama'] . ', terima kasih telah mencuci di ' . config('Laundry')->nama . '.',
            '',
            'No. nota: ' . $t['no_nota'],
            'Status: ' . TransaksiModel::STATUS[$t['status']],
            'Total: Rp ' . number_format($t['total'], 0, ',', '.'),
            $sisa > 0 ? 'Sisa tagihan: Rp ' . number_format($sisa, 0, ',', '.') : 'Pembayaran: Lunas',
        ];

        if ($t['status'] === 'selesai') {
            $baris[] = '';
            $baris[] = 'Cucian Anda sudah selesai dan siap diambil.';
        }

        return 'https://wa.me/' . $no . '?text=' . rawurlencode(implode("\n", $baris));
    }
}
