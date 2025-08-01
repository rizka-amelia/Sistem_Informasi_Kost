<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends CI_Controller {
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
        $this->load->model('Madmin');
    }
 
    public function index()
    {
        // Ambil data admin untuk ditampilkan di form
        $id_admin = $this->session->userdata("id_admin");
        $data['admin'] = $this->Madmin->detail($id_admin);

        if ($this->input->post()) {
            $this->form_validation->set_rules("username_admin", "Username", "required");
            $this->form_validation->set_rules("password_admin", "Password");
            $this->form_validation->set_rules("nama_admin", "Nama", "required");
            $this->form_validation->set_rules("no_hp_admin", "No HP");
            $this->form_validation->set_rules("alamat_admin", "Alamat");
            $this->form_validation->set_message("required", "%s wajib diisi");

            // Validasi password jika diisi
            if (!empty($this->input->post('password_admin'))) {
                $this->form_validation->set_rules("password_admin", "Password", "min_length[6]");
            }

            if ($this->form_validation->run() == TRUE) {
                $inputan = $this->input->post();
                if ($this->Madmin->ubah($id_admin, $inputan)) {
                    $this->session->set_flashdata('pesan_sukses', 'Akun berhasil diubah.');
                } else {
                    $this->session->set_flashdata('pesan_gagal', 'Akun gagal diubah.');
                }
                redirect('akun', 'refresh');
            }
        }

        $this->load->view('header');
        $this->load->view('akun', $data);
    }

    public function register()
    {
        if ($this->input->post()) {
            // Validasi input
            $this->form_validation->set_rules("username_admin", "Username", "required|valid_email");
            $this->form_validation->set_rules("password_admin", "Password", "required|min_length[6]");
            $this->form_validation->set_rules("nama_admin", "Nama", "required");
            $this->form_validation->set_rules("no_hp_admin", "No HP", "required|numeric");
            $this->form_validation->set_rules("alamat_admin", "Alamat", "required");

            if ($this->form_validation->run() == TRUE) {
                $inputan = $this->input->post();
                $data = [
                    'username_admin' => $inputan['username_admin'],
                    'password_admin' => sha1($inputan['password_admin']),
                    'nama_admin'     => $inputan['nama_admin'],
                    'no_hp_admin'    => $inputan['no_hp_admin'],
                    'alamat_admin'   => $inputan['alamat_admin']
                ];

                if ($this->Madmin->tambah($data)) {
                    $this->session->set_flashdata('pesan_sukses', 'Registrasi berhasil.');
                } else {
                    $this->session->set_flashdata('pesan_gagal', 'Registrasi gagal.');
                }
                redirect('register', 'refresh');
            }
        }

        $this->load->view('register');
    }
}
