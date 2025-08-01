<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Msisa_waktu');
    }

    public function waktu() {
        $data['sisa_waktu'] = $this->Msisa_waktu->getData();
        $this->load->view('sisa_waktu_tampil', $data);
    }
}
