<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sisa_waktu extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Msisa_waktu');
    }

    public function index() {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $data['sisa_waktu'] = $this->Msisa_waktu->getDataByPelanggan($id_pelanggan);
        $this->load->view("header"); 
        $this->load->view('sisa_waktu_tampil', $data);
        $this->load->view("footer");
    }
}

