<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mbayar extends CI_Model
{
    // Mengambil semua data pembayaran
    public function tampil()
    {
        $this->db->select('bayar.*, pelanggan.nama_pelanggan, kamar.no as nomor_kamar');
        $this->db->from('bayar');
        $this->db->join('pelanggan', 'bayar.id_pelanggan = pelanggan.id_pelanggan', 'left');
        $this->db->join('kamar', 'bayar.id_kamar = kamar.id_kamar', 'left');
        $this->db->order_by('id_pembayaran', 'DESC');
        return $this->db->get()->result_array();
    }

    // Mengambil data pembayaran berdasarkan ID
    public function detail($id_pembayaran)
    {
        return $this->db->get_where("bayar", ["id_pembayaran" => $id_pembayaran])->row_array();
    }

    // Menambah data pembayaran baru
    public function tambah($data)
    {
        return $this->db->insert("bayar", $data);
    }

    // Update data pembayaran
    public function update($id_pembayaran, $data)
    {
        $this->db->where('id_pembayaran', $id_pembayaran);
        return $this->db->update("bayar", $data);
    }

    // Hapus data pembayaran
    public function hapus($id_pembayaran)
    {
        $this->db->where('id_pembayaran', $id_pembayaran);
        return $this->db->delete("bayar");
    }

    // Mengambil tagihan yang belum dibayar
    public function get_tagihan_belum_bayar($id_penghuni)
    {
        // Implementasi sesuai dengan logika bisnis aplikasi kost
        // Misalnya mengambil data dari tabel tagihan atau sewa
        $this->db->where('id_penghuni', $id_penghuni);
        $this->db->where('status_bayar', 'belum_bayar');
        return $this->db->get('tagihan')->result_array();
    }
}