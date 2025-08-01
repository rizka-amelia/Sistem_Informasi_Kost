<?php
class Mkamar extends CI_Model {
    function tampil() {
        $this->db->select('kamar.*, pelanggan.nama_pelanggan');
        $this->db->from('kamar');
        $this->db->join('pelanggan', 'kamar.id_pelanggan = pelanggan.id_pelanggan', 'left');
        return $this->db->get()->result_array();
    }

    function simpan($inputan) {
        $data = [
            'no' => $inputan['no'],
            'fasilitas' => $inputan['fasilitas'],
            'harga' => $inputan['harga'],
            'status' => $inputan['status'],
            'foto_kamar' => $inputan['foto_kamar'],
            'id_pelanggan' => $inputan['id_pelanggan'] ? $inputan['id_pelanggan'] : null
        ];
        $this->db->insert('kamar', $data);
        return $this->db->insert_id();
    }

    function hapus($id_kamar) {
        $this->db->where('id_kamar', $id_kamar);
        $this->db->delete('kamar');
    }

    function detail($id_kamar) {
        $this->db->where('id_kamar', $id_kamar);
        $query = $this->db->get('kamar');
        return $query->row_array();
    }

    function ubah($inputan, $id_kamar) {
        $this->db->where('id_kamar', $id_kamar);
        $this->db->update('kamar', $inputan);
    }
     function tambah() {
        $inputan = $this->input->post();
        $this->form_validation->set_rules("no_kamar", "No Kamar", "required");
        $this->form_validation->set_rules("fasilitas_kamar", "Deskripsi Paket Menu", "required");
        $this->form_validation->set_rules("harga", "Harga Kamar", "required|numeric");
         $this->form_validation->set_rules("status", "Status", "required");
        $this->form_validation->set_message("numeric", "%s harus berupa angka");

        if ($this->form_validation->run() == TRUE) {
            $config['upload_path'] = './../uploads/kamar/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $this->load->library('upload', $config);

            if ($this->upload->do_upload("foto_kamar")) {
                $inputan['foto_kamar'] = $this->upload->data("file_name");
            }

            $this->Mkamar->simpan($inputan);
            $this->session->set_flashdata('pesan_sukses', 'Data berhasil disimpan');
            redirect('Menu', 'refresh');
        }

        $this->load->view('header');
        $this->load->view('kamar_tambah');
        $this->load->view('footer');
    }

    function get_by_id($id_kamar) {
        $this->db->where('id_kamar', $id_kamar);
        $query = $this->db->get('kamar');
        return $query->row_array();
    }
}