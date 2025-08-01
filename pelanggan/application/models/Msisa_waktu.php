<?php
class Msisa_waktu extends CI_Model {
    public function getDataByPelanggan($id_pelanggan) {
        $this->db->select('p.id_pelanggan, p.nama_pelanggan, p.tanggal_masuk, p.durasi, p.tanggal_keluar, k.no');
        $this->db->from('pelanggan p');
        // Perbaikan JOIN: ruangan_kamar di tabel pelanggan di-JOIN dengan no di tabel kamar
        $this->db->join('kamar k', 'k.no = p.ruangan_kamar', 'left');
        $this->db->where('p.id_pelanggan', $id_pelanggan);
        $query = $this->db->get()->result_array();

        foreach ($query as &$row) {
            if (!empty($row['tanggal_keluar'])) {
                $today = new DateTime();
                $checkout = new DateTime($row['tanggal_keluar']);
                $interval = $today->diff($checkout);
                
                // Perbaikan logika perhitungan sisa waktu
                if ($checkout >= $today) {
                    $days = $interval->days;
                    $row['sisa_waktu'] = $days . ' Hari';
                } else {
                    $row['sisa_waktu'] = 'Habis';
                }
            } else {
                $row['sisa_waktu'] = 'Habis';
            }
        }

        return $query;
    } 

    public function index() {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $data['sisa_waktu'] = $this->Msisa_waktu->getDataByPelanggan($id_pelanggan);
        $this->load->view("header"); 
        $this->load->view('sisa_waktu_tampil', $data);
        $this->load->view("footer");
    }
}
