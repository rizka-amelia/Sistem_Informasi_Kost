<style>
    .main-wrapper {
        margin-top: 70px; /* Sesuaikan dengan tinggi header */
        min-height: calc(100vh - 70px);
        background-color: #f8f9fa;
        padding: 30px 20px;
    }

    .container-waktu {
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-title {
        font-family: 'Motena Golden', serif;
        font-size: 32px;
        text-align: center;
        margin-bottom: 40px;
        color: #90323D;
    }

    .waktu-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 30px;
    }

    .sisa-waktu {
        font-weight: bold;
        padding: 8px 15px;
        border-radius: 20px;
        display: inline-block;
        min-width: 100px;
    }

    .sisa-waktu.danger {
        background-color: #dc3545;
        color: white;
    }

    .sisa-waktu.warning {
        background-color: #ffc107;
        color: #212529;
    }

    .sisa-waktu.success {
        background-color: #28a745;
        color: white;
    }

    .no-data {
        text-align: center;
        padding: 50px 20px;
        color: #6c757d;
        font-style: italic;
    }

    .info-card {
        background: linear-gradient(135deg, #90323D, #7A2A35);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
    }

    .info-card h4 {
        margin-bottom: 10px;
        font-weight: 600;
    }

    .info-card p {
        margin: 0;
        opacity: 0.9;
    }

    .legend {
        margin-top: 20px;
        text-align: center;
    }
    .legend span {
        display: inline-block;
        margin: 0 10px 5px 0;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
    }
    .legend .success { background: #28a745; }
    .legend .warning { background: #ffc107; color: #212529; }
    .legend .danger { background: #dc3545; }

    /* Responsive Design */
    @media (max-width: 768px) {
        .main-wrapper {
            padding: 20px 10px;
        }
        
        .waktu-card {
            padding: 20px 15px;
        }
        
        .page-title {
            font-size: 26px;
        }
        
        .table {
            font-size: 14px;
        }
        
        .table thead th,
        .table tbody td {
            padding: 10px 8px;
        }
        
        .sisa-waktu {
            font-size: 12px;
            padding: 6px 10px;
            min-width: 80px;
        }
    }

    @media (max-width: 576px) {
        .table thead th:nth-child(3),
        .table tbody td:nth-child(3) {
            display: none;
        }
        
        .table thead th,
        .table tbody td {
            padding: 8px 5px;
            font-size: 12px;
        }
    }

    .sisa-waktu-card {
        margin: 80px auto 0 auto;
        max-width: 400px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        padding: 40px 30px;
        text-align: center;
    }
    .sisa-waktu-value {
        font-size: 48px;
        font-weight: bold;
        margin-bottom: 10px;
        border-radius: 12px;
        display: inline-block;
        padding: 12px 32px;
        color: #fff;
    }
    .sisa-waktu-value.success { background: #28a745; }
    .sisa-waktu-value.warning { background: #ffc107; color: #212529; }
    .sisa-waktu-value.danger { background: #dc3545; }
    .sisa-waktu-label {
        font-size: 18px;
        color: #90323D;
        margin-bottom: 0;
    }
</style>

<div class="main-wrapper">
    <div class="container-waktu">
        <h2 class="page-title">Sisa Waktu Tinggal</h2>
        
        <div class="info-card">
            <h4><i class="fas fa-info-circle me-2"></i>Informasi</h4>
            <p>Berikut adalah informasi sisa waktu tinggal Anda di kost. Pastikan untuk memperpanjang sebelum tanggal keluar.</p>
        </div>
        <?php if (!empty($sisa_waktu) && isset($sisa_waktu[0])): ?>
            <div class="table-" style="margin-bottom:30px;">
                <table class="table table-bordered align-middle" style="background: white;">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Keluar</th>
                            <th>Durasi</th>
                            <th>Sisa Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $row = $sisa_waktu[0];
                            $sisa = $row['sisa_waktu'] ?? '';
                            $class = '';
                            if (is_numeric(str_replace(' Hari', '', $sisa))) {
                                $days = (int) $sisa;
                                if ($days <= 7) $class = 'table-danger';
                                elseif ($days <= 30) $class = 'table-warning';
                                else $class = 'table-success';
                            } elseif ($sisa === 'Habis') {
                                $class = 'table-danger';
                            }
                        ?>
                        <tr class="<?= $class ?>">
                            <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['no'] ?? '-') ?></td>
                            <td><?= !empty($row['tanggal_masuk']) ? date('d-m-Y', strtotime($row['tanggal_masuk'])) : '-' ?></td>
                            <td><?= !empty($row['tanggal_keluar']) ? date('d-m-Y', strtotime($row['tanggal_keluar'])) : '-' ?></td>
                            <td><?= htmlspecialchars($row['durasi'] ?? '-') ?> bulan</td>
                            <td>
                                <span class="sisa-waktu <?= $class == 'table-danger' ? 'danger' : ($class == 'table-warning' ? 'warning' : 'success') ?>">
                                    <?= htmlspecialchars($sisa) ?>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <div class="sisa-waktu-card">
            <?php if (!empty($sisa_waktu) && isset($sisa_waktu[0]['sisa_waktu'])): ?>
                <?php
                    $sisa = $sisa_waktu[0]['sisa_waktu'] ?? '';
                    $class = 'success';
                    if (is_numeric(str_replace(' Hari', '', $sisa))) {
                        $days = (int) $sisa;
                        if ($days <= 7) $class = 'danger';
                        elseif ($days <= 30) $class = 'warning';
                    } elseif ($sisa === 'Habis') {
                        $class = 'danger';
                    }
                ?>
                <div class="sisa-waktu-label">Sisa Waktu Tinggal Anda</div>
                <div class="sisa-waktu-value <?= $class ?>">
                    <?= htmlspecialchars($sisa ?? '') ?>
                </div>
                <div>
                    <?php if ($class == 'danger'): ?>
                        <small style="color:#dc3545;">Segera perpanjang masa tinggal Anda!</small>
                    <?php elseif ($class == 'warning'): ?>
                        <small style="color:#ffc107;">Sisa waktu kurang dari 1 bulan.</small>
                    <?php else: ?>
                        <small style="color:#28a745;">Masa tinggal masih aman.</small>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-calendar-times fa-3x mb-3 text-muted"></i>
                    <h5>Tidak Ada Data</h5>
                    <p>Belum ada data sisa waktu tinggal yang tersedia.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>