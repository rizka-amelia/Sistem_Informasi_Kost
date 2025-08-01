<?php
// Proses form jika data dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_admin = $this->session->userdata('id_admin'); // Ambil ID admin dari session
    $inputan = [
        'username_admin' => $this->input->post('username_admin'),
        'password_admin' => $this->input->post('password_admin'),
        'nama_admin'    => $this->input->post('nama_admin'),
        'no_hp_admin'    => $this->input->post('no_hp_admin'),
        'alamat_admin'   => $this->input->post('alamat_admin')
    ];

    // Panggil fungsi ubah
    $result = $this->ubah($id_admin, $inputan);

    // Tampilkan pesan alert berdasarkan hasil
    if ($result === false) {
        echo "<script>alert('Tidak ada perubahan data.');</script>";
    } elseif ($result) {
        echo "<script>alert('Akun berhasil diubah.');</script>";
    } else {
        echo "<script>alert('Gagal mengubah akun.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-control {
            background-color: #D9D9D9;
            color: black;
        }
       .btn-custom {
            font-family: 'Apple Garamond', serif;
            font-size: 30px;
            background-color: #90323D;
            color: white;
            border: none;
            border-radius: 17px;
            width: 200px;
            height: 52px;
        }

         .form-label {
            font-weight: 600;
        }
        .form-control {
            background-color: #e9e9e9;
            border: none;
            border-radius: 10px;
        }
        .btn-maroon {
            background-color: #7c2c2c;
            color: white;
            border-radius: 10px;
            padding: 10px 30px;
        }
        .btn-maroon:hover {
        background-color: #641f1f;
        }
        @font-face {
            font-family: 'Motena Golden';
            src: url('<?= base_url("assets/fonts/MotenaGolden.ttf") ?>') format('truetype');
        }
        @font-face {
            font-family: 'Apple Garamond';
            src: url('<?= base_url("assets/fonts/AppleGaramond.ttf") ?>') format('truetype');
        }

        body {
            font-family: 'Apple Garamond', serif;
            background-color: #f8f9fa;
        }

        /* Judul: Data Profil */
        .page-title {
            font-family: 'Motena Golden', serif;
            font-size: 30px;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Label seperti Nama, No HP, dll */
        .form-label {
            font-family: 'Apple Garamond', serif;
            font-size: 25px;
            font-weight: normal;
        }

        /* Isi input field */
        .form-control {
            font-family: 'Apple Garamond', serif;
            font-size: 20px;
            background-color: #e9e9e9;
            border: none;
            border-radius: 10px;
            color: black;
        }
        h4.fw-bold {
            font-family: 'Apple Garamond', serif;
            font-size: 30px;
            font-weight: bold;
        }

    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="content">
            <div class="page-title">Data Profil</div>
                <form method="post">
                     <!-- Nama -->
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama_admin" class="form-control" value="<?php echo set_value('nama_admin', $this->session->userdata('nama_admin')); ?>">
                        <span class="text-danger small"><?php echo form_error('nama_admin'); ?></span>
                    </div>
                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="username_admin" class="form-control" value="<?php echo set_value('username_admin', 
                        $this->session->userdata('username_admin')); ?>">
                        <span class="text-danger small"><?php echo form_error('username_admin'); ?></span>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password_admin" class="form-control">
                        <span class="text-danger small"><?php echo form_error('password_admin'); ?></span>
                    </div>

                    <!-- No HP -->
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp_admin" class="form-control" value="<?php echo set_value('no_hp_admin', $this->session->userdata('no_hp_admin')); ?>">
                        <span class="text-danger small"><?php echo form_error('no_hp_admin'); ?></span>
                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamat_admin" class="form-control" value="<?php echo set_value('alamat_admin', $this->session->userdata('alamat_admin')); ?>">
                        <span class="text-danger small"><?php echo form_error('alamat_admin'); ?></span>
                    </div>
                    
                        <button type="submit" class="btn btn-custom">Ubah Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>