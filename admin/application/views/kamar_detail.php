<div class="container mt-4">
    <h3>Detail Kamar</h3>
    <table class="table table-bordered">
        <tr>
            <th>Nomor Kamar</th>
            <td><?= $kamar['no']; ?></td>
        </tr>
        <tr>
            <th>Fasilitas</th>
            <td><?= $kamar['fasilitas']; ?></td>
        </tr>
        <tr>
            <th>Harga</th>
            <td>Rp<?= number_format($kamar['harga'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= $kamar['status']; ?></td>
        </tr>
        <tr>
            <th>Foto</th>
            <td>
                <?php if ($kamar['foto_kamar']): ?>
                    <img src="<?= base_url('./../uploads/kamar/' . $kamar['foto_kamar']); ?>" width="200">
                <?php else: ?>
                    Tidak ada foto
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <a href="<?= base_url('kamar'); ?>" class="btn btn-secondary">Kembali</a>
</div>
