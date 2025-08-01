<?php
class Mmenu extends CI_Model {
    function tampil() {
        $query = $this->db->get("menu");
        return $query->result_array();
    }

    public function getMenuById($id_menu) {
        $this->db->where('id_menu', $id_menu);
        $query = $this->db->get('menu');
        return $query->row_array();
    }

    // Simpan Data Menu Baru
    function simpan($inputan) {
        $this->db->insert('menu', $inputan);
    }

    public function detail($id_menu) {
        $this->db->where('id_menu', $id_menu);
        $query = $this->db->get('menu');  
        return $query->row_array();
    }


}
