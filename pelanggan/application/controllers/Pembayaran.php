<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Mbayar");
        $this->load->library('upload');
        if (!$this->session->userdata("id_pelanggan")) { 
            redirect('login', 'refresh');
        }
    }

    public function index()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $this->db->select('kamar.*, pelanggan.nama_pelanggan');
        $this->db->from('kamar');
        $this->db->join('pelanggan', 'kamar.id_pelanggan = pelanggan.id_pelanggan', 'left');
        $this->db->where('kamar.id_pelanggan', $id_pelanggan);
        $kamar = $this->db->get()->row_array();

        if (!$kamar) {
            $data['kamar'] = null;
            $data['pembayaran'] = null;
            $this->load->view('header');
            $this->load->view('bayar_tampil', $data);
            $this->load->view('footer');
            return;
        }

        $bulan = date('m');
        $tahun = date('Y');
        $pembayaran = $this->db->get_where('bayar', [
            'id_pelanggan' => $id_pelanggan,
            'id_kamar' => $kamar['id_kamar'],
            'bulan' => $bulan,
            'tahun' => $tahun
        ])->row_array();

        $data['kamar'] = $kamar;
        $data['pembayaran'] = $pembayaran;
        $this->load->view('header');
        $this->load->view('bayar_tampil', $data);
        $this->load->view('footer');
    }
    public function proses_bayar()
    {
        if ($this->input->post()) {
            $config['upload_path'] = './../uploads/pembayaran/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            $this->upload->initialize($config);

            $bukti_pembayaran = '';
            if ($this->upload->do_upload('bukti_pembayaran')) {
                $upload_data = $this->upload->data();
                $bukti_pembayaran = $upload_data['file_name'];
            }

                $data_bayar = array(
                    'nama_pelanggan' => $this->session->userdata('nama_pelanggan'),
                    'id_kamar' => $this->session->userdata('id_kamar'),
                    'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran'),
                    'jumlah_pembayaran' => $this->input->post('jumlah_pembayaran'),
                    'bukti_pembayaran' => $bukti_pembayaran,
                    'id_pelanggan' => $this->session->userdata('id_pelanggan')
                );

            if ($this->Mbayar->tambah($data_bayar)) {
                $this->session->set_flashdata('success', 'Pembayaran berhasil dikirim');
            } else {
                $this->session->set_flashdata('error', 'Pembayaran gagal dikirim');
            }
            
            redirect('pembayaran');
        }
    }

    public function detail($id_bayar)
    {
        $data['bayar'] = $this->Mbayar->detail($id_bayar);
        $this->load->view("header");
        $this->load->view("bayar_detail", $data);   
        $this->load->view("footer");
    }

    public function upload()
    {
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $id_kamar = $this->input->post('id_kamar');
        $jumlah_pembayaran = $this->input->post('jumlah_pembayaran');
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');
        $tanggal_pembayaran = date('Y-m-d');

        $config['upload_path'] = './../uploads/pembayaran/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('bukti_pembayaran')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('pembayaran');
        } else {
            $upload_data = $this->upload->data();
            $bukti_pembayaran = $upload_data['file_name'];

            $this->db->where([
                'id_pelanggan' => $id_pelanggan,
                'id_kamar' => $id_kamar,
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);
            $cek = $this->db->get('bayar')->row_array();

            $data = [
                'id_pelanggan' => $id_pelanggan,
                'id_kamar' => $id_kamar,
                'jumlah_pembayaran' => $jumlah_pembayaran,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'tanggal_pembayaran' => $tanggal_pembayaran,
                'bukti_pembayaran' => $bukti_pembayaran,
                'status' => 'Belum Bayar'
            ];

            if ($cek) {
                $this->db->where('id_pembayaran', $cek['id_pembayaran']);
                $this->db->update('bayar', $data);
            } else {
                $this->db->insert('bayar', $data);
            }

            $this->session->set_flashdata('pesan_sukses', 'Bukti pembayaran berhasil diupload, menunggu verifikasi admin.');
            redirect('pembayaran');
        }
    }
}