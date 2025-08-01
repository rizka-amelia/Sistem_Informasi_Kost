<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background-color: #ffffff;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      background-color: #fff;
      display: flex;
      width: 900px;
      border-radius: 6px;
      overflow: hidden;
    }

    .left-panel {
      flex: 1;
      padding: 50px 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .left-panel h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 24px;
      color: #000;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group label {
      font-size: 14px;
      margin-bottom: 6px;
      display: block;
      font-weight: 500;
    }

    .form-group input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .btn-login {
      background-color: #3d5a2a;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      width: 100%;
      margin-top: 5px;
    }

    .btn-login:hover {
      background-color: #2e431f;
    }

    .signup-link {
      margin-top: 14px;
      font-size: 13px;
      text-align: center;
    }

    .signup-link a {
      color: #0056d2;
      text-decoration: none;
      font-weight: 500;
    }

    .right-panel {
      flex: 1;
      background-color: #f6f8fc;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .right-panel img {
      width: 100%;
      height: auto;
      padding: 30px;
    }

    @media (max-width: 900px) {
      .card {
        flex-direction: column;
        width: 90%;
      }

      .right-panel {
        order: -1;
      }

      .right-panel img {
        padding: 20px;
      }

      .left-panel {
        padding: 30px 20px;
      }
    }
  </style>
  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="card">
    <div class="left-panel">
      <h2>Selamat datang kembali</h2>

      <!-- ALERT FLASH MESSAGE -->
      <?php if ($this->session->flashdata('pesan_gagal')): ?>
      <script>
        Swal.fire({
          icon: 'error',
          title: 'Login Gagal',
          text: '<?= $this->session->flashdata('pesan_gagal'); ?>'
        });
      </script>
      <?php endif; ?>

      <?php if ($this->session->flashdata('pesan_sukses')): ?>
      <script>
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: '<?= $this->session->flashdata('pesan_sukses'); ?>'
        });
      </script>
      <?php endif; ?>

      <!-- FORM LOGIN -->
      <form method="post" action="<?= base_url('welcome') ?>">
        <div class="form-group">
          <label for="username_pelanggan" class="form-label">Username</label>
          <input type="email" id="username_pelanggan" name="username_pelanggan" class="form-control" 
            placeholder="Masukkan Email" value="<?= set_value('username_pelanggan'); ?>" required>
          <div class="text-danger small">
            <?= form_error('username_pelanggan'); ?>
          </div>
        </div>

        <div class="form-group">
          <label for="password_pelanggan" class="form-label">Password</label>
          <input type="password" id="password_pelanggan" name="password_pelanggan" class="form-control" 
            placeholder="Masukkan Password" value="<?= set_value('password_pelanggan'); ?>" required>
          <div class="text-danger small">
            <?= form_error('password_pelanggan'); ?>
          </div>
        </div>

        <button type="submit" class="btn-login">Login</button>
      </form>

      <div class="signup-link">
        Belum punya akun? <a href="<?= base_url('welcome/register') ?>">Silahkan daftar</a>
      </div>
    </div>

    <div class="right-panel">
      <img src="https://codia-f2c.s3.us-west-1.amazonaws.com/image/2025-07-16/VMEMAZ4zVM.png" alt="House Illustration">
    </div>
  </div>
</body>
</html>
