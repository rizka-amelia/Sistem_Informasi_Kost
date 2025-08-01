<div class="container mt-4">
    <h3>Data Kamar</h3>
    <?= $this->session->flashdata('pesan_sukses'); ?>
    <a href="<?= base_url('kamar/tambah'); ?>" class="btn btn-primary mb-3">Tambah Kamar</a>
    <table class="table table-bordered" id="dataTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Kamar</th>
                <th>Fasilitas</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Penghuni</th>
                <th>Foto</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kamar as $key => $row): ?>
                <tr>
                    <td><?= $key+1; ?></td>
                    <td><?= $row['no']; ?></td>
                    <td><?= $row['fasilitas']; ?></td>
                    <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= $row['status']; ?></td>
                    <td>
                        <?php 
                        if ($row['status'] == 'Terisi' && !empty($row['nama_pelanggan'])) {
                            echo $row['nama_pelanggan'];
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php if (!empty($row['foto_kamar'])): ?>
                            <img src="<?= base_url('./../uploads/kamar/' . $row['foto_kamar']); ?>" alt="Foto Kamar" width="100">
                        <?php else: ?>
                            Tidak ada foto
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= base_url('kamar/detail/' . $row['id_kamar']); ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="<?= base_url('kamar/ubah/' . $row['id_kamar']); ?>" class="btn btn-warning btn-sm">Ubah</a>
                        <a href="<?= base_url('kamar/hapus/' . $row['id_kamar']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
