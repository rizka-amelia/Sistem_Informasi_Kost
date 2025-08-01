<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {


    public function index()
    {
        // Cek ulang status login
        $is_logged_in = $this->session->userdata('logged_in') === TRUE;

        // Kirim info login ke header
        $data['is_logged_in'] = $is_logged_in;
        $data['nama_pelanggan'] = $this->session->userdata('nama_pelanggan');

        $this->load->view('header', $data);
        $this->load->view('home');
        $this->load->view('footer');
    }
}