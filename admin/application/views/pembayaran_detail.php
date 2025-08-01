<div class="container mt-4">
    <h3>Detail Pembayaran</h3>
    <table class="table table-bordered">
        <tr>
            <th>Nama Penghuni</th>
            <td><?= htmlspecialchars($bayar['nama_pelanggan'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Nomor Kamar</th>
            <td><?= htmlspecialchars($bayar['nomor_kamar'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Tanggal Pembayaran</th>
            <td><?= date('d-m-Y', strtotime($bayar['tanggal_pembayaran'])) ?></td>
        </tr>
        <tr>
            <th>Jumlah Pembayaran</th>
            <td>Rp<?= number_format($bayar['jumlah_pembayaran'], 0, ',', '.') ?></td>
        </tr>
        <tr>
            <th>Status Pembayaran</th>
            <td>
                <?php if ($bayar['status'] == 'Sudah Bayar'): ?>
                    <span class="badge bg-success">Sudah Bayar</span>
                <?php else: ?>
                    <span class="badge bg-danger">Belum Bayar</span>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>Bukti Pembayaran</th>
            <td>
                <?php if (!empty($bayar['bukti_pembayaran'])): ?>
                    <a href="<?= base_url('../uploads/pembayaran/' . $bayar['bukti_pembayaran']) ?>" target="_blank">
                        <img src="<?= base_url('../uploads/pembayaran/' . $bayar['bukti_pembayaran']) ?>" width="180" class="img-thumbnail">
                    </a>
                <?php else: ?>
                    Tidak ada bukti pembayaran
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <a href="<?= base_url('pembayaran'); ?>" class="btn btn-secondary mb-1">Kembali</a>
    <?php if ($bayar['status'] == 'Belum Bayar'): ?>
    <form method="post" action="<?= base_url('pembayaran/verifikasi/' . $bayar['id_pembayaran']) ?>">
        <button type="submit" class="btn btn-success">Verifikasi Pembayaran</button>
    </form>
<?php endif; ?>
</div>
