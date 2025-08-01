<?php
class Mbayar extends CI_Model {
    function tampil() {
        $this->db->select('bayar.*, pelanggan.nama_pelanggan, kamar.no as nomor_kamar');
        $this->db->from('bayar');
        $this->db->join('pelanggan', 'bayar.id_pelanggan = pelanggan.id_pelanggan', 'left');
        $this->db->join('kamar', 'bayar.id_kamar = kamar.id_kamar', 'left');
        $this->db->order_by('id_pembayaran', 'DESC');
        return $this->db->get()->result_array();
    }

    function simpan($inputan) {
        $this->db->insert('bayar', $inputan);
        return $this->db->insert_id();
    }

    function hapus($id_pembayaran) {
        $this->db->where('id_pembayaran', $id_pembayaran);
        $this->db->delete('bayar');
    }

    function detail($id_pembayaran) {
        $this->db->select('bayar.*, pelanggan.nama_pelanggan, kamar.no as nomor_kamar');
        $this->db->from('bayar');
        $this->db->join('pelanggan', 'bayar.id_pelanggan = pelanggan.id_pelanggan', 'left');
        $this->db->join('kamar', 'bayar.id_kamar = kamar.id_kamar', 'left');
        $this->db->where('bayar.id_pembayaran', $id_pembayaran);
        return $this->db->get()->row_array();
    }

    function ubah($inputan, $id_pembayaran) {
        $this->db->where('id_pembayaran', $id_pembayaran);
        $this->db->update('bayar', $inputan);
    }
}