<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mpelanggan extends CI_Model {

    public function tampil() {
        return $this->db->get('pelanggan')->result_array();
    }

    public function detail($id_pelanggan) {
        return $this->db->get_where('pelanggan', ['id_pelanggan' => $id_pelanggan])->row_array();
    }

    public function get_pelanggan($id_pelanggan) {
        $this->db->select('p.*, k.id_kamar, k.fasilitas, k.harga');
        $this->db->from('pelanggan p');
        $this->db->join('kamar k', 'p.id_kamar = k.id_kamar', 'left');
        $this->db->where('p.id_pelanggan', $id_pelanggan);
        return $this->db->get()->row_array();
    }

    public function login($inputan) {
        $username = $inputan['username_pelanggan'];
        $password = sha1($inputan['password_pelanggan']);

        $this->db->where('username_pelanggan', $username);
        $this->db->where('password_pelanggan', $password);
        $user = $this->db->get('pelanggan')->row_array();

        if ($user) {
            $session_data = [
                'id_pelanggan'       => $user['id_pelanggan'],
                'username_pelanggan' => $user['username_pelanggan'],
                'nama_pelanggan'     => $user['nama_pelanggan'],
                'no_hp_pelanggan'    => $user['no_hp_pelanggan'],
                'alamat_pelanggan'   => $user['alamat_pelanggan'],
                'logged_in'          => TRUE
            ];

            if (!empty($user['id_kamar'])) {
                $session_data['id_kamar'] = $user['id_kamar'];
            }

            $this->session->set_userdata($session_data);
            return true;
        }

        return false;
    }

public function ubah($id_pelanggan, $inputan) {
    $pelanggan_lama = $this->db->get_where('pelanggan', ['id_pelanggan' => $id_pelanggan])->row_array();

    $data = [
        'username_pelanggan' => $inputan['username_pelanggan'],
        'nama_pelanggan'     => $inputan['nama_pelanggan'],
        'no_hp_pelanggan'    => $inputan['no_hp_pelanggan'],
        'alamat_pelanggan'   => $inputan['alamat_pelanggan'],
        'ruangan_kamar'      => $inputan['ruangan_kamar'],
    ];

    // Update password jika diisi
    if (!empty($inputan['password_pelanggan'])) {
        $data['password_pelanggan'] = sha1($inputan['password_pelanggan']);
    }

    // Deteksi perubahan selain password
    $ada_perubahan = false;
    foreach ($data as $key => $value) {
        if ($key != 'password_pelanggan' && (!isset($pelanggan_lama[$key]) || $pelanggan_lama[$key] != $value)) {
            $ada_perubahan = true;
            break;
        }
    }

    // Jika password diisi, otomatis anggap ada perubahan
    if (!empty($inputan['password_pelanggan'])) {
        $ada_perubahan = true;
    }

    if (!$ada_perubahan) return false;

    $this->db->where('id_pelanggan', $id_pelanggan);
    if ($this->db->update('pelanggan', $data)) {
        // Update session
        $this->session->set_userdata([
            'username_pelanggan' => $data['username_pelanggan'],
            'nama_pelanggan'     => $data['nama_pelanggan'],
            'no_hp_pelanggan'    => $data['no_hp_pelanggan'],
            'alamat_pelanggan'   => $data['alamat_pelanggan'],
            'ruangan_kamar'      => $data['ruangan_kamar'],
        ]);
        return true;
    }
    return false;
}
}
