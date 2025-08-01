<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mpenghuni extends CI_Model {
    
    private $table = 'pelanggan';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_all() {
        return $this->db->get('pelanggan')->result_array();
    }
    
    function tampil() {
        try {
            $this->db->select('*');
            $this->db->from($this->table);
            $this->db->order_by('id_pelanggan', 'DESC');
            
            $query = $this->db->get();
            
            if ($query) {
                return $query->result_array();
            }
            
            return [];
            
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->tampil(): ' . $e->getMessage());
            return [];
        }
    }
    
    function detail($id_pelanggan) {
        try {
            $this->db->where('id_pelanggan', $id_pelanggan);
            $query = $this->db->get($this->table);
            
            if ($query && $query->num_rows() > 0) {
                return $query->row_array();
            }
            
            return null;
            
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->detail(): ' . $e->getMessage());
            return null;
        }
    }
    
    function hapus($id_pelanggan) {
        try {
            // Cek apakah data ada
            $existing = $this->detail($id_pelanggan);
            if (!$existing) {
                return false;
            }
            
            $this->db->where('id_pelanggan', $id_pelanggan);
            return $this->db->delete($this->table);
            
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->hapus(): ' . $e->getMessage());
            return false;
        }
    }
    
    function tambah($data) {
        try {
            return $this->db->insert($this->table, $data);
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->tambah(): ' . $e->getMessage());
            return false;
        }
    }
    
    // PERBAIKAN: Ganti nama fungsi dari edit() menjadi update()
    public function update($id_pelanggan, $data) {
        try {
            $this->db->where('id_pelanggan', $id_pelanggan);
            return $this->db->update($this->table, $data);
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->update(): ' . $e->getMessage());
            return false;
        }
    }

    function hitung_total() {
        try {
            return $this->db->count_all($this->table);
        } catch (Exception $e) {
            log_message('error', 'Error di Mpenghuni->hitung_total(): ' . $e->getMessage());
            return 0;
        }
    }
    
    // HAPUS fungsi ubah() yang menyebabkan infinite loop
}
?>