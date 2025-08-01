<?php
class Kamar extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model("Mkamar");
        $this->load->model("Mpenghuni");

        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
    }

    function index() {
        $data["kamar"] = $this->Mkamar->tampil();
        $this->load->view("header");
        $this->load->view("kamar_tampil", $data);
    }

    function tambah() {
        $this->form_validation->set_rules("no", "No Kamar", "required");
        $this->form_validation->set_rules("fasilitas", "Fasilitas", "required");
        $this->form_validation->set_rules("harga", "Harga", "required|numeric");
        $this->form_validation->set_rules("status", "Status", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();

            $config['upload_path']   = './../uploads/kamar/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048; // 2MB
            $this->load->library('upload', $config);

            if (!empty($_FILES['foto_kamar']['name'])) {
                if ($this->upload->do_upload('foto_kamar')) {
                    $upload_data = $this->upload->data();
                    $inputan['foto_kamar'] = $upload_data['file_name'];
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $this->load->view('header');
                    $this->load->view('kamar_tambah', $data);
                    return;
                }
            } else {
                $inputan['foto_kamar'] = '';
            }

            $this->Mkamar->simpan($inputan);
            $this->session->set_flashdata('pesan_sukses', 'Data berhasil disimpan');
            redirect('kamar', 'refresh');
        } else {
            $data['error'] = validation_errors();
            $this->load->view('header');
            $this->load->view('kamar_tambah', $data);
        }
    }

    function hapus($id_kamar) {
        $detail = $this->Mkamar->detail($id_kamar);
        if (!empty($detail['foto_kamar'])) {
            @unlink('./../uploads/kamar/' . $detail['foto_kamar']);
        }

        $this->Mkamar->hapus($id_kamar);
        $this->session->set_flashdata('pesan_sukses', 'Data berhasil dihapus');
        redirect('kamar', 'refresh');
    }

    function ubah($id_kamar) {
        $data['kamar'] = $this->Mkamar->get_by_id($id_kamar);
        $data['pelanggan'] = $this->Mpenghuni->get_all();

        $this->form_validation->set_rules("no", "No Kamar", "required");
        $this->form_validation->set_rules("fasilitas", "Fasilitas", "required");
        $this->form_validation->set_rules("harga", "Harga", "required|numeric");
        $this->form_validation->set_rules("status", "Status", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();

            $config['upload_path']   = './../uploads/kamar/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $this->load->library('upload', $config);

            if (!empty($_FILES['foto_kamar']['name'])) {
                if ($this->upload->do_upload('foto_kamar')) {
                    $upload_data = $this->upload->data();
                    $inputan['foto_kamar'] = $upload_data['file_name'];
                    if (!empty($data['kamar']['foto_kamar']) && file_exists('./../uploads/kamar/'.$data['kamar']['foto_kamar'])) {
                        unlink('./../uploads/kamar/'.$data['kamar']['foto_kamar']);
                    }
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $this->load->view('header');
                    $this->load->view('kamar_ubah', $data);
                    return;
                }
            } else {
                $inputan['foto_kamar'] = $data['kamar']['foto_kamar'];
            }

            $this->Mkamar->ubah($inputan, $id_kamar,);
            $this->session->set_flashdata('pesan_sukses', 'Data berhasil diupdate');
            redirect('kamar', 'refresh');
        } else {
            $data['error'] = validation_errors();
            $this->load->view('header');
            $this->load->view('kamar_ubah', $data);
        }
    }

    function detail($id_kamar) {
        $data['kamar'] = $this->Mkamar->detail($id_kamar);

        if (empty($data['kamar'])) {
            show_404();
        }

        $this->load->view("header");
        $this->load->view("kamar_detail", $data);
    }
}
