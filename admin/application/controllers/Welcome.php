<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Welcome extends CI_Controller {

    public function index()
    {
        if ($this->input->post()) { 
            $inputan = $this->input->post();
    
            $this->form_validation->set_rules("username_admin", "Username", "required");
            $this->form_validation->set_rules("password_admin", "Password", "required");
            $this->form_validation->set_message("required", "%s wajib diisi");
    
            if ($this->form_validation->run() == TRUE) {
                $this->load->model('Madmin');
                $output = $this->Madmin->login($inputan);
    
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
        $this->form_validation->set_rules("username_admin", "Username", "required");
        $this->form_validation->set_rules("password_admin", "Password", "required");
        $this->form_validation->set_rules("nama_admin", "Nama", "required");
        $this->form_validation->set_rules("no_hp_admin", "No HP", "required");
        $this->form_validation->set_rules("alamat_admin", "Alamat", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");
    
        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();
    
            $data = [
                'username_admin' => $inputan['username_admin'],
                'password_admin' => sha1($inputan['password_admin']),
                'nama_admin'    => $inputan['nama_admin'],
                'no_hp_admin'    => $inputan['no_hp_admin'],
                'alamat_admin'    => $inputan['alamat_admin'],
            ];
            $this->db->insert('admin', $data);
            $this->session->set_flashdata('pesan_sukses', 'Pendaftaran berhasil! Silahkan login.');
            redirect('/', 'refresh'); 
        }
        $this->load->view('register');
    }
    }