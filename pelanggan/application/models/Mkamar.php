<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mkamar extends CI_Model
{
    // Ambil semua kamar
    public function get_all_kamar()
    {
        return $this->db->get('kamar')->result_array();
    }

    // Ambil kamar berdasarkan ID
    public function get_kamar($id_kamar)
    {
        $this->db->where('id_kamar', $id_kamar);
        return $this->db->get('kamar')->row_array();
    }

    // Ambil kamar yang tersedia (status kosong)
    public function get_kamar_tersedia()
    {
        $this->db->where('status', 'Kosong');
        $this->db->order_by('id_kamar', 'ASC');
        return $this->db->get('kamar')->result_array();
    }

    // Update status kamar
    public function update_status($id_kamar, $status)
    {
        $this->db->where('id_kamar', $id_kamar);
        return $this->db->update('kamar', ['status' => $status]);
    }

    // Tambah kamar baru (untuk admin)
    public function tambah_kamar($data)
    {
        return $this->db->insert('kamar', $data);
    }

    // Update kamar (untuk admin)
    public function update_kamar($id_kamar, $data)
    {
        $this->db->where('id_kamar', $id_kamar);
        return $this->db->update('kamar', $data);
    }

    // Hapus kamar (untuk admin)
    public function hapus_kamar($id_kamar)
    {
        $this->db->where('id_kamar', $id_kamar);
        return $this->db->delete('kamar');
    }
}