<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends CI_Controller {
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("id_pelanggan")) {
            redirect('/', 'refresh');
        }
        $this->load->model('Mpelanggan');
    }
 
    public function index()
    {
        // Ambil data pelanggan untuk ditampilkan di form
        $id_pelanggan = $this->session->userdata("id_pelanggan");
        $data['pelanggan'] = $this->Mpelanggan->detail($id_pelanggan);

        if ($this->input->post()) {
            $this->form_validation->set_rules("username_pelanggan", "Username", "required");
            $this->form_validation->set_rules("password_pelanggan", "Password");
            $this->form_validation->set_rules("nama_pelanggan", "Nama", "required");
            $this->form_validation->set_rules("no_hp_pelanggan", "No HP");
            $this->form_validation->set_rules("alamat_pelanggan", "Alamat");
            $this->form_validation->set_rules("ruangan_kamar", "Ruangan");
            $this->form_validation->set_message("required", "%s wajib diisi");

            // Validasi password jika diisi
            if (!empty($this->input->post('password_pelanggan'))) {
                $this->form_validation->set_rules("password_pelanggan", "Password", "min_length[6]");
            }

            if ($this->form_validation->run() == TRUE) {
                $inputan = $this->input->post();
                if ($this->Mpelanggan->ubah($id_pelanggan, $inputan)) {
                    $this->session->set_flashdata('pesan_sukses', 'Akun berhasil diubah.');
                } else {
                    $this->session->set_flashdata('pesan_gagal', 'Akun gagal diubah.');
                }
                redirect('akun', 'refresh');
            }
        }

        $this->load->view('header');
        $this->load->view('akun', $data);
        $this->load->view('footer');
    }

    public function register()
    {
        if ($this->input->post()) {
            // Validasi input
            $this->form_validation->set_rules("username_pelanggan", "Username", "required|valid_email");
            $this->form_validation->set_rules("password_pelanggan", "Password", "required|min_length[6]");
            $this->form_validation->set_rules("nama_pelanggan", "Nama", "required");
            $this->form_validation->set_rules("no_hp_pelanggan", "No HP", "required|numeric");
            $this->form_validation->set_rules("alamat_pelanggan", "Alamat", "required");
             $this->form_validation->set_rules("ruangan_kamar", "Ruangan", "required|numeric");

            if ($this->form_validation->run() == TRUE) {
                $inputan = $this->input->post();
                $data = [
                    'username_pelanggan' => $inputan['username_pelanggan'],
                    'password_pelanggan' => sha1($inputan['password_pelanggan']),
                    'nama_pelanggan'     => $inputan['nama_pelanggan'],
                    'no_hp_pelanggan'    => $inputan['no_hp_pelanggan'],
                    'alamat_pelanggan'   => $inputan['alamat_pelanggan'],
                    'ruangan_kamar'   => $inputan['ruangan_kamar']
                ];

                if ($this->Mpelanggan->tambah($data)) {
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
