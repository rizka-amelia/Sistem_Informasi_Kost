<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-control {
            background-color: #e9e9e9;
            border: none;
            border-radius: 10px;
            color: black;
            font-family: 'Apple Garamond', serif;
            font-size: 20px;
        }
        .btn-custom {
            font-family: 'Apple Garamond', serif;
            font-size: 25px;
            background-color: #90323D;
            color: white;
            border: none;
            border-radius: 17px;
            width: 200px;
            height: 52px;
            margin-top: 20px;
            margin-bottom: 60px;
        }
        .form-label {
            font-family: 'Apple Garamond', serif;
            font-size: 25px;
            font-weight: normal;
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
            padding-top: 80px;
        }
        .page-title {
            font-family: 'Motena Golden', serif;
            font-size: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
        <div class="alert alert-success text-center">
            <?= $this->session->flashdata('pesan_sukses') ?>
        </div>
    <?php elseif ($this->session->flashdata('pesan_gagal')): ?>
        <div class="alert alert-danger text-center">
            <?= $this->session->flashdata('pesan_gagal') ?>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="content">
            <div class="page-title">Data Profil</div>
            <form method="post">
                <!-- Nama -->
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama_pelanggan" class="form-control"
                        value="<?php echo set_value('nama_pelanggan', $this->session->userdata('nama_pelanggan')); ?>">
                    <span class="text-danger small"><?php echo form_error('nama_pelanggan'); ?></span>
                </div>
                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="username_pelanggan" class="form-control"
                        value="<?php echo set_value('username_pelanggan', $this->session->userdata('username_pelanggan')); ?>">
                    <span class="text-danger small"><?php echo form_error('username_pelanggan'); ?></span>
                </div>
                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password_pelanggan" class="form-control">
                    <span class="text-danger small"><?php echo form_error('password_pelanggan'); ?></span>
                </div>
                <!-- No HP -->
                <div class="mb-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp_pelanggan" class="form-control"
                        value="<?php echo set_value('no_hp_pelanggan', $this->session->userdata('no_hp_pelanggan')); ?>">
                    <span class="text-danger small"><?php echo form_error('no_hp_pelanggan'); ?></span>
                </div>
                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat_pelanggan" class="form-control"
                        value="<?php echo set_value('alamat_pelanggan', $this->session->userdata('alamat_pelanggan')); ?>">
                    <span class="text-danger small"><?php echo form_error('alamat_pelanggan'); ?></span>
                </div>
                <!-- Ruangan/kamar -->
                <div class="mb-3">
                    <label class="form-label">Ruangan/kamar</label>
                    <input type="text" name="ruangan_kamar" class="form-control"
                        value="<?php echo set_value('ruangan_kamar', $this->session->userdata('ruangan_kamar')); ?>">
                    <span class="text-danger small"><?php echo form_error('ruangan_kamar'); ?></span>
                </div>
                <button type="submit" class="btn btn-custom">Ubah Profil</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
