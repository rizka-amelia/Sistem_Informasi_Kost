<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Welcome extends CI_Controller {

    public function index()
    {
        if ($this->input->post()) { 
            $inputan = $this->input->post();
    
            $this->form_validation->set_rules("username_pelanggan", "Username", "required");
            $this->form_validation->set_rules("password_pelanggan", "Password", "required");
            $this->form_validation->set_message("required", "%s wajib diisi");
    
            if ($this->form_validation->run() == TRUE) {
                $this->load->model('Mpelanggan');
                $output = $this->Mpelanggan->login($inputan);
    
                if ($output == true) {
                    $this->session->set_flashdata('pesan_sukses', 'Berhasil login');
                    redirect('home', 'refresh');
                } else {
                    $this->session->set_flashdata('pesan_gagal', 'Username atau password salah');
                    redirect('/', 'refresh');
                }
            }
        }
    
        $this->load->view('login');
    }
    
    public function register()
    {
        $this->form_validation->set_rules("username_pelanggan", "Username", "required");
        $this->form_validation->set_rules("password_pelanggan", "Password", "required");
        $this->form_validation->set_rules("nama_pelanggan", "Nama", "required");
        $this->form_validation->set_rules("no_hp_pelanggan", "No HP", "required");
        $this->form_validation->set_rules("alamat_pelanggan", "Alamat", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");
    
        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();
    
            $data = [
                'username_pelanggan' => $inputan['username_pelanggan'],
                'password_pelanggan' => sha1($inputan['password_pelanggan']),
                'nama_pelanggan'    => $inputan['nama_pelanggan'],
                'no_hp_pelanggan'    => $inputan['no_hp_pelanggan'],
                'alamat_pelanggan'    => $inputan['alamat_pelanggan'],
            ];
            $this->db->insert('pelanggan', $data);
            $this->session->set_flashdata('pesan_sukses', 'Pendaftaran berhasil! Silahkan login.');
            redirect('/', 'refresh'); 
        }
        $this->load->view('register');
    }
    }