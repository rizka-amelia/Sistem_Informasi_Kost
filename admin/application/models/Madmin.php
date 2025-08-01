<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Madmin extends CI_Model {
    function tampil() {
        $q = $this->db->get('admin');
        return $q->result_array();
    }

    function detail($id_admin) {
        $this->db->where('id_admin', $id_admin);
        $q = $this->db->get('admin');
        return $q->row_array();
    }
    
   public function login($inputan) {
        $username_admin = $inputan['username_admin'];
        $password_admin = sha1($inputan['password_admin']);

        $this->db->where('username_admin', $username_admin);
        $this->db->where('password_admin', $password_admin);
        $q = $this->db->get('admin');
        $cekadmin = $q->row_array();

        if (!empty($cekadmin)) {
            // Set session jika login berhasil
            $this->session->set_userdata([
                "id_admin"       => $cekadmin["id_admin"],
                "username_admin" => $cekadmin["username_admin"],
                "nama_admin"     => $cekadmin["nama_admin"],
                "no_hp_admin"    => $cekadmin["no_hp_admin"],
                "alamat_admin"   => $cekadmin["alamat_admin"]
            ]);
            return true;
        }

        return false;
    }

    public function ubah($id_admin, $inputan) {
        // Ambil data admin saat ini dari database
        $admin_sekarang = $this->db->get_where('admin', ['id_admin' => $id_admin])->row_array();
    
        // Siapkan data yang akan diupdate
        $data = [
            'username_admin' => $inputan['username_admin'],
            'nama_admin'    => $inputan['nama_admin'],
            'no_hp_admin'    => $inputan['no_hp_admin'],
            'alamat_admin'   => $inputan['alamat_admin']
        ];
    
        // Jika password diisi, update password
        if (!empty($inputan['password_admin'])) {
            $data['password_admin'] = sha1($inputan['password_admin']);
        }
    
        // Bandingkan data input dengan data saat ini
        $ada_perubahan = false;
        foreach ($data as $key => $value) {
            if ($admin_sekarang[$key] != $value) {
                $ada_perubahan = true;
                break;
            }
        }
    
        // Jika tidak ada perubahan, kembalikan false
        if (!$ada_perubahan) {
            return false; // Tidak ada perubahan
        }
    
        // Update data
        $this->db->where('id_admin', $id_admin);
        $update = $this->db->update('admin', $data);
    
        // Update session jika berhasil
        if ($update) {
            $this->session->set_userdata([
                'username_admin' => $inputan['username_admin'],
                'nama_admin'    => $inputan['nama_admin'],
                'no_hp_admin'    => $inputan['no_hp_admin'],
                'alamat_admin'   => $inputan['alamat_admin']
            ]);
            return true;
        }
        return false;
    }
    public function tambah($data) {
        return $this->db->insert('admin', $data);
    }
    
}