<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    function __construct() {
        parent::__construct(); 
        if (!$this->session->userdata("id_admin")) {
            redirect('/');
        }
    }

    public function index() {
        $data['total_kamar'] = $this->db->count_all('kamar');
        $data['kamar_kosong'] = $this->db->where('id_pelanggan IS NULL', null, false)->count_all_results('kamar');
        $data['kamar_terisi'] = $this->db->where('id_pelanggan IS NOT NULL', null, false)->count_all_results('kamar');
        $data['jumlah_penghuni'] = $this->db->count_all('pelanggan');
        $data['pemasukan_bulan_ini'] = $this->db->select_sum('jumlah_pembayaran')->where('MONTH(tanggal_pembayaran)', 
        date('m'))->where('YEAR(tanggal_pembayaran)', date('Y'))->get('bayar')->row()->jumlah_pembayaran ?? 0;
        $data['belum_verifikasi'] = $this->db->where('status', 'Belum Bayar')->count_all_results('bayar');
        $this->load->view('header');
        $this->load->view('home', $data);
    }
    
}