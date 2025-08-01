
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalakost - Sistem Manajemen Kost</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rancho&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="./assets/css/styles.min.css" />
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header Styles */
        .header-wrapper {
            height: 70px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        header {
            background: #90323D;
            height: 70px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 4px 15px rgba(139, 75, 71, 0.3);
            border-bottom: 3px solid #7A3E3A;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-section h1 {
            font-family: 'Rancho', cursive;
            color: white;
            font-size: 2.5rem;
            font-weight: normal;
            margin: 0;
            letter-spacing: 1px;
            text-shadow: 2px 2px 0 #7b3d3b, 0 0 6px rgba(255, 255, 255, 0.8);
            -webkit-text-stroke: 1px #B98989;
        }

        .main-nav {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .main-nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .main-nav a:hover {
            color: #ffdede;
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.1);
        }

        .main-nav a.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: bold;
        }

        .account-elements {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-info:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .user-avatar i {
            color: white;
            font-size: 1.2rem;
        }

        .user-name {
            font-weight: 500;
            font-size: 0.95rem;
            color: white;
        }

        /* Hamburger button styles */
        .hamburger {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
            padding: 5px;
            border-radius: 4px;
            transition: background 0.3s ease;
        }

        .hamburger:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Mobile Navigation */
        .mobile-nav {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #90323D;
            padding: 20px;
            transform: translateY(-100%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 4px 15px rgba(139, 75, 71, 0.3);
        }

        .mobile-nav.active {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .mobile-nav a:last-child {
            border-bottom: none;
        }

        .mobile-nav a:hover {
            color: #ffdede;
            padding-left: 10px;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 12px 20px;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: rgba(139, 75, 71, 0.1);
            color: #8B4B47;
        }

        .dropdown-toggle::after {
            display: none !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            .main-nav {
                display: none;
            }

            .logo-section h1 {
                font-size: 1.8rem;
            }

            .user-name {
                display: none;
            }

            header {
                padding: 0 15px;
            }

            .account-elements {
                display: none;
            }
        }

        /* Content Area */
        .main-wrapper {
            margin-top: 70px;
            display: flex;
            flex: 1;
        }

        .body-wrapper {
            flex: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3 px-4 py-2 rounded shadow" style="z-index: 9999;">
            <?= $this->session->flashdata('pesan_sukses') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('pesan_gagal')): ?>
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="alert alert-danger position-fixed top-0 start-50 translate-middle-x mt-3 px-4 py-2 rounded shadow" style="z-index: 9999;">
            <?= $this->session->flashdata('pesan_gagal') ?>
        </div>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="header-wrapper">
        <header>
            <div class="logo-section">
                <h1>Kalakost</h1>
            </div>

            <!-- Navigation untuk Desktop -->
            <?php if ($this->session->userdata('logged_in')): ?>
                <!-- Jika sudah login -->
                <nav class="main-nav">
                    <a href="<?= base_url('home') ?>" class="<?= $this->uri->segment(1) == 'home' ? 'active' : '' ?>">
                        <i class="fas fa-home me-2"></i>Beranda
                    </a>
                    <a href="<?= base_url('pembayaran') ?>" class="<?= $this->uri->segment(1) == 'pembayaran' ? 'active' : '' ?>">
                        <i class="fas fa-credit-card me-2"></i>Pembayaran
                    </a>
                    <a href="<?= base_url('sisa_waktu') ?>" class="<?= $this->uri->segment(1) == 'waktu' ? 'active' : '' ?>">
                        <i class="fas fa-clock me-2"></i>Sisa Waktu
                    </a>
                </nav>

                <div class="account-elements dropdown">
                    <div class="user-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <span class="user-name">
                            <?= $this->session->userdata('nama_pelanggan') ?: 'Pelanggan'; ?>
                        </span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="<?= base_url('akun') ?>" class="dropdown-item"><i class="fas fa-user me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <!-- Jika belum login -->
                <nav class="main-nav">
                    <a href="<?= base_url('home') ?>" class="<?= $this->uri->segment(1) == 'home' ? 'active' : '' ?>">
                        <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                    </a>
                    <a href="<?= base_url('welcome/register') ?>" class="btn btn-light btn-sm" style="background-color: #90323D; color: white;">
    <i class="fas fa-user-plus me-1"></i>Daftar
</a>

                    <a href="<?= base_url('welcome') ?>" class="btn btn-light btn-sm" style="background-color: #90323D; color: white;">
    <i class="fas fa-sign-in-alt me-1"></i>Masuk
</a>

                </nav>
            <?php endif; ?>

            <!-- Hamburger untuk mobile -->
            <button class="hamburger" id="hamburgerBtn">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Mobile Navigation -->
            <nav class="mobile-nav" id="mobileNav">
                <?php if ($this->session->userdata('logged_in')): ?>
                    <a href="<?= base_url('home') ?>"><i class="fas fa-home me-2"></i>Beranda</a>
                    <a href="<?= base_url('pembayaran') ?>"><i class="fas fa-credit-card me-2"></i>Pembayaran</a>
                    <a href="<?= base_url('waktu') ?>"><i class="fas fa-clock me-2"></i>Sisa Waktu</a>
                    <a href="<?= base_url('akun') ?>"><i class="fas fa-user me-2"></i>Profile</a>
                    <a href="<?= base_url('logout') ?>" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('home') ?>"><i class="fas fa-map-marker-alt me-2"></i>Lokasi</a>
                   <a href="<?= base_url('welcome/register') ?>"><i class="fas fa-user-plus me-2"></i>Daftar</a>
<a href="<?= base_url('welcome') ?>"><i class="fas fa-sign-in-alt me-2"></i>Masuk</a>

                <?php endif; ?>
            </nav>
        </header>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const mobileNav = document.getElementById('mobileNav');

            if (hamburgerBtn && mobileNav) {
                hamburgerBtn.addEventListener('click', function() {
                    mobileNav.classList.toggle('active');
                    
                    // Toggle hamburger icon
                    const icon = hamburgerBtn.querySelector('i');
                    if (mobileNav.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });

                // Close mobile nav when clicking outside
                document.addEventListener('click', function(event) {
                    if (!hamburgerBtn.contains(event.target) && !mobileNav.contains(event.target)) {
                        mobileNav.classList.remove('active');
                        const icon = hamburgerBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
        });
    </script>