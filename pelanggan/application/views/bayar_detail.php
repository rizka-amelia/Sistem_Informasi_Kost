<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran - Kalakost</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .navbar {
            background-color: #8b4d47;
            padding: 15px 0;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 40px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            background-color: white;
            border-radius: 50%;
        }

        .detail-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }

        .status-badge {
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
            width: 100%;
        }

        .status-success {
            background-color: #28a745;
            color: white;
        }

        .status-pending {
            background-color: #ffc107;
            color: #000;
        }

        .status-failed {
            background-color: #dc3545;
            color: white;
        }

        .detail-grid {
            display: grid;
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 2px solid #f8f9fa;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
            font-size: 16px;
        }

        .detail-value {
            font-weight: 500;
            color: #333;
            font-size: 16px;
            text-align: right;
        }

        .bukti-pembayaran {
            text-align: center;
            margin: 30px 0;
        }

        .bukti-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-top: 15px;
        }

        .button-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s;
        }

        .btn-back {
            background-color: #6c757d;
            color: white;
        }

        .btn-back:hover {
            background-color: #545b62;
        }

        .btn-print {
            background-color: #17a2b8;
            color: white;
        }

        .btn-print:hover {
            background-color: #138496;
        }

        .footer {
            background-color: #8b4d47;
            color: white;
            padding: 40px 0;
            margin-top: 80px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .footer-section h3 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .copyright {
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            .navbar, .footer, .button-container {
                display: none;
            }
            
            .detail-container {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Main Content -->
    <div class="detail-container">
        <h1 class="page-title">Detail Pembayaran #<?= $bayar['id_pembayaran'] ?></h1>

        <!-- Status Badge -->
        <div class="status-badge status-pending">
            Status: Menunggu Verifikasi
        </div>

        <!-- Detail Information -->
        <div class="detail-grid">
            <div class="detail-row">
                <span class="detail-label">ID Pembayaran:</span>
                <span class="detail-value"><?= htmlspecialchars($bayar['id_pembayaran']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Nama Pemesan:</span>
                <span class="detail-value"><?= htmlspecialchars($bayar['nama_pemesan']) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">ID Kamar:</span>
                <span class="detail-value"><?= htmlspecialchars($bayar['id_kamar'] ?? 'Tidak tersedia') ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Tanggal Pembayaran:</span>
                <span class="detail-value"><?= date('d F Y', strtotime($bayar['tanggal_pembayaran'])) ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Jumlah Pembayaran:</span>
                <span class="detail-value">Rp <?= number_format($bayar['jumlah_pembayaran'], 0, ',', '.') ?></span>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">ID Penghuni:</span>
                <span class="detail-value"><?= htmlspecialchars($bayar['id_penghuni'] ?? 'Tidak tersedia') ?></span>
            </div>
        </div>

        <!-- Bukti Pembayaran -->
        <?php if (!empty($bayar['bukti_pembayaran'])): ?>
            <div class="bukti-pembayaran">
                <h3>Bukti Pembayaran</h3>
                <?php 
                $file_extension = pathinfo($bayar['bukti_pembayaran'], PATHINFO_EXTENSION);
                if (in_array(strtolower($file_extension), ['jpg', 'jpeg', 'png', 'gif'])): ?>
                    <img src="<?= base_url('uploads/pembayaran/' . $bayar['bukti_pembayaran']); ?>" 
                         alt="Bukti Pembayaran" class="bukti-image">
                <?php else: ?>
                    <div style="padding: 20px; background-color: #f8f9fa; border-radius: 10px; margin-top: 15px;">
                        <p>📄 <?= htmlspecialchars($bayar['bukti_pembayaran']) ?></p>
                        <a href="<?= base_url('uploads/pembayaran/' . $bayar['bukti_pembayaran']); ?>" 
                           target="_blank" class="btn" style="margin-top: 10px; background-color: #007bff;">
                            Lihat File
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="button-container">
            <a href="<?= base_url('pembayaran') ?>" class="btn btn-back">
                ← Kembali
            </a>
            <button onclick="window.print()" class="btn btn-print">
                🖨️ Cetak
            </button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Kalakost</h3>
            </div>
            <div class="footer-section">
                <h3>Kontak Kami</h3>
                <div class="contact-info">
                    <div>📞 +62 857xxxx</div>
                    <div>📍 Lorem Ipsum is simply dummy</div>
                </div>
            </div>
            <div class="footer-section">
                <div class="copyright">
                    ©2025<br>
                    Kalakost
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Auto-hide success/error messages after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>