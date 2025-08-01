<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penghuni extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Cek session admin
        if (!$this->session->userdata("id_admin")) {
            redirect('/', 'refresh');
        }

        // Load model
        $this->load->model('Mpenghuni');
    }

    public function index() {
        try {
            $data['pelanggan'] = $this->Mpenghuni->tampil();

            $this->load->view('header');
            $this->load->view('penghuni_tampil', $data);

        } catch (Exception $e) {
            $data['pelanggan'] = [];
            $data['error'] = 'Terjadi kesalahan saat memuat data pelanggan';

            $this->load->view('header');
            $this->load->view('penghuni_tampil', $data);
        }
    }

    public function detail($id_pelanggan = null) {
        // Validasi parameter
        if (!$id_pelanggan || !is_numeric($id_pelanggan)) {
            show_404();
            return;
        }

        try {
            $pelanggan = $this->Mpenghuni->detail($id_pelanggan);

            if (!$pelanggan) {
                show_404();
                return;
            }

            $data["pelanggan"] = $pelanggan;

            $this->load->view('header');
            $this->load->view('penghuni_detail', $data);
            $this->load->view('footer');

        } catch (Exception $e) {
            show_error('Terjadi kesalahan saat memuat detail pelanggan', 500);
        }
    }

    public function hapus($id_pelanggan = null) {
        if (!$id_pelanggan || !is_numeric($id_pelanggan)) {
            $this->session->set_flashdata('error', 'ID pelanggan tidak valid');
            redirect('penghuni');
            return;
        }

        try {
            $result = $this->Mpenghuni->hapus($id_pelanggan);

            if ($result) {
                $this->session->set_flashdata('success', 'Data pelanggan berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus data pelanggan');
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menghapus data');
        }

        redirect('penghuni');
    }
    
    // PERBAIKAN: Fungsi ubah() yang diperbaiki
    public function ubah($id_pelanggan = null) {
        if (!$id_pelanggan || !is_numeric($id_pelanggan)) {
            show_404();
            return;
        }

        try {
            $pelanggan = $this->Mpenghuni->detail($id_pelanggan);
            if (!$pelanggan) {
                show_404();
                return;
            }

            // Jika form disubmit
            if ($this->input->post()) {
                // Validasi input
                $this->load->library('form_validation');
                $this->form_validation->set_rules('nama_pelanggan', 'Nama Pelanggan', 'required|trim');
                $this->form_validation->set_rules('durasi', 'Durasi', 'required|numeric');
                $this->form_validation->set_rules('tanggal_masuk', 'Tanggal Masuk', 'required');
                $this->form_validation->set_rules('tanggal_keluar', 'Tanggal Keluar', 'required');

                if ($this->form_validation->run() == FALSE) {
                    $data['pelanggan'] = $pelanggan;
                    $data['error'] = validation_errors();
                } else {
                    $data_update = [
                        'nama_pelanggan' => $this->input->post('nama_pelanggan', true),
                        'durasi' => $this->input->post('durasi', true),
                        'tanggal_masuk' => $this->input->post('tanggal_masuk', true),
                        'tanggal_keluar' => $this->input->post('tanggal_keluar', true),
                    ];

                    // PERBAIKAN: Panggil fungsi update() bukan ubah()
                    $result = $this->Mpenghuni->update($id_pelanggan, $data_update);

                    if ($result) {
                        $this->session->set_flashdata('pesan_sukses', 'Data pelanggan berhasil diperbarui');
                        redirect('penghuni');
                        return;
                    } else {
                        $data['pelanggan'] = $pelanggan;
                        $data['error'] = 'Gagal mengubah data pelanggan';
                    }
                }
            } else {
                $data['pelanggan'] = $pelanggan;
            }

            $this->load->view('header');
            $this->load->view('penghuni_ubah', $data);

        } catch (Exception $e) {
            log_message('error', 'Error di Penghuni->ubah(): ' . $e->getMessage());
            show_error('Terjadi kesalahan saat mengubah data pelanggan', 500);
        }
    }
}
?>