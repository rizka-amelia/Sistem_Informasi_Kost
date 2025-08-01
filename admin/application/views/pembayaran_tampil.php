<div class="container mt-4">
    <h3>Data Pembayaran</h3>
    <?= $this->session->flashdata('pesan_sukses'); ?>
    <div class="table-responsive">
        <style>
            .btn-verifikasi {
                background-color: #ff9800; /* oranye */
                color: #fff;
                border: none;
            }
            .btn-verifikasi:hover {
                background-color: #e68900;
            }

        </style>
        <table class="table table-bordered" id="dataTable">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nomor Kamar</th>
                    <th>Nama Penghuni</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Jumlah Pembayaran</th>
                    <th>Bukti Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bayar as $key => $row): ?>
                    <tr>
                        <td><?= $key + 1; ?></td>
                        <td><?= htmlspecialchars($row['nomor_kamar']); ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-'); ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_pembayaran'])); ?></td>
                        <td>Rp<?= number_format($row['jumlah_pembayaran'], 0, ',', '.'); ?></td>
                        <td>
                            <?php if ($row['bukti_pembayaran']): ?>
                                <a href="<?= base_url('./../uploads/pembayaran/' . $row['bukti_pembayaran']) ?>" target="_blank">
                                    <img src="<?= base_url('../uploads/pembayaran/' . $row['bukti_pembayaran']) ?>" width="80" class="img-thumbnail">
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['status'] == 'Belum Bayar'): ?>
                                <a href="<?= base_url('pembayaran/verifikasi/' . $row['id_pembayaran']) ?>" class="btn btn-verifikasi btn-sm">Verifikasi</a>
                            <?php else: ?>
                                <span class="badge bg-success">Sudah Bayar</span>
                            <?php endif; ?>

                        </td>
                        <td>
                            <a href="<?= base_url('pembayaran/detail/' . $row['id_pembayaran']); ?>" class="btn btn-info btn-sm">Detail</a>
                            <a href="<?= base_url('pembayaran/hapus/' . $row['id_pembayaran']); ?>" class="btn btn-danger btn-sm" onclick="return 
                            confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
