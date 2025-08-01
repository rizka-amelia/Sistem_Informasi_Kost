<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mmenu');
        $this->load->model('Mpesanan');

        // Cek apakah pelanggan sudah login
        if (!$this->session->userdata("id_pelanggan")) {
            redirect('/', 'refresh');
        }

        include 'midtrans-php/Midtrans.php';
        // Konfigurasi Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-GhKTCM2ZLMcq8zAdp4RwqwR6';
        \Midtrans\Config::$clientKey = 'SB-Mid-client-XBcxg-o_EsSqO4xh';
        \Midtrans\Config::$isProduction = false; // Ubah ke `true` jika di production
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    // Proses pengisian pesanan
    public function proses_pesanan()
    {
        $jumlah = $this->input->post('quantity'); // Ambil jumlah dari form
        $id_menu = $this->input->post('id_menu');
        $notes = $this->input->post('notes');
        $alamat = $this->input->post('alamat');

        // Ambil data menu berdasarkan id_menu
        $menu = $this->Mmenu->getMenuById($id_menu);
        if (empty($menu)) {
            show_error('Menu tidak ditemukan!', 404);
        }

        $hargaMenu = $menu['harga_menu'];
        $subtotal = $hargaMenu * $jumlah; // Harga menu * jumlah
        $biayaPengantaran = 7000; // Biaya pengantaran
        $biayaAdmin = 4000; // Biaya admin
        $total = $subtotal + $biayaPengantaran + $biayaAdmin; // Total = subtotal + biaya pengantaran + biaya admin

        $id_pelanggan = $this->session->userdata('id_pelanggan');

        // Data untuk dimasukkan ke database
        $pesanan_data = [
            'id_pelanggan' => $id_pelanggan,
            'id_menu' => $id_menu,
            'notes_pesanan' => $notes,
            'alamat_pesanan' => $alamat,
            'total_harga' => $total,
            'status' => 'Pesanan Selesai',
            'biaya_pengantaran' => $biayaPengantaran,
            'biaya_admin' => $biayaAdmin,
            'subtotal_pesanan' => $subtotal,
            'jumlah' => $jumlah
        ];

        // Simpan data pesanan ke database
        $id_pesanan = $this->Mpesanan->insert($pesanan_data);

        if (!$id_pesanan) {
            show_error('Gagal melakukan pemesanan!', 500);
        }

        // Log data yang dimasukkan untuk debugging (optional)
        log_message('info', 'Pesanan berhasil disimpan dengan ID: ' . $id_pesanan);

        // Ambil data pesanan setelah disimpan
        $pesanan = $this->Mpesanan->getPesananById($id_pesanan);

        // Pastikan status pembayaran sudah berhasil
        $isPaid = isset($pesanan['status_pesanan']) && $pesanan['status_pesanan'] == 'Lunas'; // Cek status pembayaran

        // Persiapkan data untuk view
        $params = [
            'transaction_details' => [
                'order_id' => 'order-' . $id_pesanan,
                'gross_amount' => $total, // Menggunakan total yang sudah dihitung
            ],
            'customer_details' => [
                'first_name' => $this->session->userdata('username_pelanggan'),
                'nama' => $this->session->userdata('nama_pelanggan') // pastikan email ada di session
            ]
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (Exception $e) {
            log_message('error', 'Gagal mendapatkan Snap Token: ' . $e->getMessage());
            $snapToken = null;
        }

        $data = [
            'id_pesanan' => htmlspecialchars($id_pesanan ?? '', ENT_QUOTES, 'UTF-8'),
            'no_pelanggan' => htmlspecialchars($id_pelanggan ?? '', ENT_QUOTES, 'UTF-8'),
            'nama_pelanggan' => htmlspecialchars($this->session->userdata('nama_pelanggan') ?? '', ENT_QUOTES, 'UTF-8'),
            'menu' => $menu,
            'jumlah' => htmlspecialchars($jumlah ?? 0, ENT_QUOTES, 'UTF-8'),
            'subtotal' => htmlspecialchars($subtotal ?? 0, ENT_QUOTES, 'UTF-8'),
            'biaya_pengantaran' => htmlspecialchars($biayaPengantaran ?? 0, ENT_QUOTES, 'UTF-8'),
            'biaya_admin' => htmlspecialchars($biayaAdmin ?? 0, ENT_QUOTES, 'UTF-8'),
            'total' => htmlspecialchars($total ?? 0, ENT_QUOTES, 'UTF-8'),
            'notes' => htmlspecialchars($notes ?? '', ENT_QUOTES, 'UTF-8'),
            'alamat' => htmlspecialchars($alamat ?? '', ENT_QUOTES, 'UTF-8'),
            'snapToken' => $snapToken, // Menambahkan snapToken ke data view
            'isPaid' => $isPaid // Menambahkan status pembayaran ke data view
        ];
        $detail_pesanan_data = [
            'id_pesanan' => $id_pesanan,
            'status_pesanan' => 'Selesai' // Status pesanan setelah pembayaran berhasil
        ];

        // Simpan detail pesanan ke tabel detail_pesanan
        $insert_detail = $this->Mpesanan->insert_detail($detail_pesanan_data);

        if (!$insert_detail) {
            log_message('error', 'Gagal menyimpan detail pesanan untuk ID Pesanan: ' . $id_pesanan);
            show_error('Gagal menyimpan detail pesanan!', 500);
        }

        // Tampilkan halaman konfirmasi
        $this->load->view("header");
        $this->load->view('kelola_pesanan_tampil', $data);
        $this->load->view("footer");
    }


    // Konfirmasi pesanan
    public function kelola_pesanan_tampil($id_pesanan)
    {
        $pesanan = $this->Mpesanan->getPesananById($id_pesanan);
        if (empty($pesanan)) {
            show_404();
        }

        $pelanggan = $this->Mpesanan->getPelangganById($pesanan['id_pelanggan']);
        if (empty($pelanggan)) {
            show_error('Data pelanggan tidak ditemukan!', 404);
        }

        $menu = $this->Mmenu->getMenuById($pesanan['id_menu']);
        if (empty($menu)) {
            show_error('Menu tidak ditemukan!', 404);
        }

        $data = [
            'id_pesanan' => $pesanan['id_pesanan'],
            'no_pelanggan' => $pelanggan['no_pelanggan'],
            'nama_pelanggan' => $pelanggan['nama_pelanggan'],
            'menu' => $menu,
            'jumlah' => $pesanan['jumlah'],
            'notes' => $pesanan['notes'],
            'alamat' => $pesanan['alamat'],
            'subtotal' => $pesanan['subtotal']
        ];

        $this->load->view('kelola_pesanan_tampil', $data);
    }

    public function pesanan_detail($id_pesanan)
    {
        $pesanan = $this->Mpesanan->getPesananById($id_pesanan);
        if (empty($pesanan)) {
            show_404();
        }

        if ($pesanan['id_pelanggan'] !== $this->session->userdata("id_pelanggan")) {
            $this->session->set_flashdata('pesan_gagal', 'tidak valid');
            redirect('pesanan', 'refresh');
        }


        // Mendapatkan token Snap
        $snapToken = $this->midtrans->getSnapToken($pesanan);
        $data['snapToken'] = $snapToken;
        $data['pesanan'] = $pesanan;

        // Tampilkan halaman detail pesanan
        $this->load->view('kelola_pesanan_detail', $data);
        $this->load->view("header");
        $this->load->view("kelola_menu_detail", $data);
        $this->load->view("footer");
    }



    public function kelola_pesanan_detail($id_pesanan) {
        // Ambil data pesanan berdasarkan ID
        $pesanan = $this->Mpesanan->getPesananById($id_pesanan);

        // Siapkan data untuk dikirim ke view
        $data['pesanan'] = $pesanan;

        // Urutan yang benar untuk memuat view
        $this->load->view('header'); // Header
        $this->load->view('kelola_pesanan_detail', $data); // Konten utama
        $this->load->view('footer'); // Footer
    }
    
}
