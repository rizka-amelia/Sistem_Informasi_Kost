<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalakost - Sistem Manajemen Kost</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rancho&family=Prociono:wght@400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rancho&display=swap" rel="stylesheet">
    <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="./assets/css/styles.min.css" />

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
        h1{
            font-family: 'Rancho';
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
            -webkit-text-stroke: 1px #B98989; /* Perbaikan di sini */
        }


        .logo-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .logo-icon i {
            color: white;
            font-size: 1.5rem;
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

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }

        /* Sidebar Styles */
        .sidebar {
            background: linear-gradient(180deg, #E8D5C4 0%, #D4C4B0 100%);
            height: calc(100vh - 70px);
            width: 260px;
            position: fixed;
            top: 70px;
            left: 0;
            z-index: 999;
            padding: 20px 0;
            overflow-y: auto;
            border-right: 3px solid #C5B8A8;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #90323D;
            border-radius: 3px;
        }

        .sidebar-nav {
            padding: 0 10px;
        }

        .nav-small-cap {
            color: #8B4B47;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 20px 0 15px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-item {
            list-style: none;
            margin: 8px 0;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            color: #6B4E3D;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            margin: 0 10px;
            font-family: 'Prociono', serif; /* Font Prociono */
        }

        .sidebar-link:hover {
            background: #CB2F2F;
            color: white;
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: #CB2F2F;
            color: white;
            box-shadow: 0 3px 10px rgba(203, 47, 47, 0.4);
        }


        .sidebar-link i {
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }

        /* Content Area */
        .main-wrapper {
            margin-top: 70px;
            display: flex;
            flex: 1;
        }

        .body-wrapper {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
            background-color: #f8f9fa;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .logo-section h1 {
                font-size: 1.5rem;
            }
            
            .user-name {
                display: none;
            }
            
            .sidebar {
                width: 70px;
            }
            
            .body-wrapper {
                margin-left: 70px;
            }
            
            .sidebar-link span {
                font-family: 'Prociono', serif;
                font-size: 25px;
                font-weight: 400;
                white-space: nowrap; /* Mencegah text wrap */
            }
            
            .nav-small-cap span {
                display: none;
            }
        }

        /* Notification styles */
        .notification {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #dc3545;
            border: 2px solid white;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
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

    </style>
</head>

<body>
    <div class="app-container">

        <div class="header-wrapper">
            <header>
                <div class="logo-section">
                    <h1>Kalakost</h1>
                </div>
                <div class="account-elements dropdown">
                    <div class="user-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar"><i class="fas fa-user"></i></div>
                        <span class="user-name">
                            <?= $this->session->userdata('nama_admin') ?: 'Admin'; ?>
                        </span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <a href="<?= base_url('akun') ?>" class="nav-link"><i class="fas fa-user me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </header>
        </div>

        <div class="main-wrapper">
            <!-- Sidebar -->
<div class="sidebar">
    <nav class="sidebar-nav">
        <ul>
            <li class="sidebar-item">
                <a href="<?= base_url('home') ?>" class="sidebar-link <?= $this->uri->segment(1) == 'home' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?= base_url('penghuni') ?>" class="sidebar-link <?= $this->uri->segment(1) == 'penghuni' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i><span>Data Penghuni</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?= base_url('kamar') ?>" class="sidebar-link <?= $this->uri->segment(1) == 'kamar' ? 'active' : '' ?>">
                    <i class="fas fa-bed"></i><span>Data Kamar</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="<?= base_url('pembayaran') ?>" class="sidebar-link <?= $this->uri->segment(1) == 'pembayaran' ? 'active' : '' ?>">
                    <i class="fas fa-credit-card"></i><span>Pembayaran</span>
                </a>
            </li>
            </li>
        </ul>
    </nav>
</div>


            <!-- Body content area -->
            <div class="body-wrapper">
                <?php if (isset($content)) echo $content; ?>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= $this->session->flashdata('pesan_sukses'); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    <?php endif; ?>
    <?php if ($this->session->flashdata('pesan_gagal')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?= $this->session->flashdata('pesan_gagal'); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    <?php endif; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
    
    <!-- Other JS libraries -->
    <script src="./assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="./assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="./assets/js/sidebarmenu.js"></script>
    <script src="./assets/js/app.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // DataTables initialization
            $('#dataTable').DataTable({
                language: {
                    "sProcessing": "Memproses...",
                    "sLengthMenu": "Tampilkan _MENU_ data per halaman",
                    "sZeroRecords": "Tidak ada data yang sesuai",
                    "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                    "sInfoFiltered": "(disaring dari _MAX_ data keseluruhan)",
                    "sSearch": "Cari:",
                    "oPaginate": {
                        "sFirst": "Pertama",
                        "sPrevious": "Sebelumnya",
                        "sNext": "Selanjutnya",
                        "sLast": "Terakhir"
                    }
                }
            });

            // Sidebar toggle for mobile
            $('#headerCollapse').click(function() {
                $('.sidebar').toggleClass('d-none');
            });
        });
    </script>
</body>
</html>