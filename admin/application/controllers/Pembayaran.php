<?php
class Pembayaran extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model("Mbayar");
        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }
    }

    function index() {
        $data["bayar"] = $this->Mbayar->tampil();
        $this->load->view("header");
        $this->load->view("pembayaran_tampil", $data);
    }

    function tambah() {
        $this->form_validation->set_rules("nama_penghuni", "Nama Penghuni", "required");
        $this->form_validation->set_rules("kamar", "Kamar", "required");
        $this->form_validation->set_rules("tanggal_pembayaran", "Tanggal Pembayaran", "required");
        $this->form_validation->set_rules("jumlah_pembayaran", "Jumlah Pembayaran", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();

            $config['upload_path']   = './../uploads/bayar/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048; // 2MB
            $this->load->library('upload', $config);

            if (!empty($_FILES['bukti_pembayaran']['name'])) {
                if ($this->upload->do_upload('bukti_pembayaran')) {
                    $upload_data = $this->upload->data();
                    $inputan['bukti_pembayaran'] = $upload_data['file_name'];
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $this->load->view('header');
                    $this->load->view('bayar_tambah', $data);
                    return;
                }
            }

            $this->Mbayar->simpan($inputan);
            $this->session->set_flashdata('pesan_sukses', 'Data berhasil disimpan');
            redirect('bayar', 'refresh');
        }

        $this->load->view('header');
        $this->load->view('bayar_tambah');
    }

    function ubah($id_bayar) {
        $data['bayar'] = $this->Mbayar->detail($id_bayar);

        $this->form_validation->set_rules("nomor_bayar", "Nomor bayar", "required");
        $this->form_validation->set_rules("kamar", "Fasilitas bayar", "required");
        $this->form_validation->set_rules("tanggal_pembayaran", "Tanggal Pembayaran", "required");
        $this->form_validation->set_rules("jumlah_pembayaran", "Jumlah Pembayaran", "required");
        $this->form_validation->set_message("required", "%s wajib diisi");

        if ($this->form_validation->run() == TRUE) {
            $inputan = $this->input->post();

            $config['upload_path']   = './../uploads/bayar/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $this->load->library('upload', $config);

            if (!empty($_FILES['bukti_pembayaran']['name'])) {
                if ($this->upload->do_upload('bukti_pembayaran')) {
                    if (!empty($data['bayar']['bukti_pembayaran'])) {
                        @unlink('./../uploads/bayar/' . $data['bayar']['bukti_pembayaran']);
                    }
                    $upload_data = $this->upload->data();
                    $inputan['bukti_pembayaran'] = $upload_data['file_name'];
                } else {
                    $data['error'] = $this->upload->display_errors();
                    $this->load->view('header');
                    $this->load->view('bayar_ubah', $data);
                    return;
                }
            }

            $this->Mbayar->ubah($inputan, $id_bayar);
            $this->session->set_flashdata('pesan_sukses', 'Data berhasil diubah');
            redirect('bayar', 'refresh');
        }

        $this->load->view("header");
        $this->load->view("bayar_ubah", $data);
    }

    function detail($id_bayar) {
        $data['bayar'] = $this->Mbayar->detail($id_bayar);

        if (empty($data['bayar'])) {
            show_404();
        }

        $this->load->view("header");
        $this->load->view("pembayaran_detail", $data);
    }

    public function verifikasi($id_pembayaran)
    {
        $this->Mbayar->ubah(['status' => 'Sudah Bayar'], $id_pembayaran);
        $this->session->set_flashdata('pesan_sukses', 'Pembayaran berhasil diverifikasi.');
        redirect('pembayaran');
    }

    public function hapus($id_pembayaran)
    {
        $bayar = $this->Mbayar->detail($id_pembayaran);
        if ($bayar && !empty($bayar['bukti_pembayaran'])) {
            $file_path = './../uploads/pembayaran/' . $bayar['bukti_pembayaran'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        $this->Mbayar->hapus($id_pembayaran);
        $this->session->set_flashdata('pesan_sukses', 'Data pembayaran dan bukti berhasil dihapus.');
        redirect('pembayaran');
    }
}