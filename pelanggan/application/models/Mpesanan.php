<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mpesanan extends CI_Model {

    // Menampilkan semua pesanan
    public function tampil() {
        $this->db->select('*');
        $this->db->from('pesanan');
        $this->db->join('detail_pesanan', 'pesanan.id_pesanan = detail_pesanan.id_pesanan');
        return $this->db->get()->result_array();
    }
    // Menampilkan detail pesanan berdasarkan ID
    public function getPesananById($id_pesanan) {
        $this->db->where('id_pesanan', $id_pesanan);
        return $this->db->get('pesanan')->row_array();
    }
    // Mengambil pelanggan berdasarkan ID
    public function getPelangganById($id_pelanggan) {
        $this->db->where('id_pelanggan', $id_pelanggan);
        return $this->db->get('pelanggan')->row_array();
    }
    // Mendapatkan menu berdasarkan ID
    public function getMenuById($id_menu) {
        $this->db->where('id_menu', $id_menu);
        return $this->db->get('menu')->row_array();
    }

    // Menambahkan pesanan baru
    public function insert($data) {
        $this->db->insert('pesanan', $data);
        return $this->db->insert_id(); // Mengembalikan ID pesanan yang baru dimasukkan
    }
    // Menambahkan pesanan baru
    public function insert_detail($data) {
        return $this->db->insert('detail_pesanan', $data);
    }

    function transaksi_pelanggan_beli($id_pelanggan){
		$this->db->where('id_pelanggan_beli', $id_pelanggan);
		$q = $this->db->get('transaksi');
		$d = $q->result_array();
		return $d;
	}

}
?>
