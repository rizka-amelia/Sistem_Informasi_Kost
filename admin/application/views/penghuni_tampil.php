<div class="container mt-4">
    <h3>Data Pelanggan</h3>

    <?php if ($this->session->flashdata('pesan_sukses')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('pesan_sukses'); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Durasi</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Keluar</th>
                    <th>Sisa Waktu</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pelanggan as $key => $row): ?>
                    <tr>
                        <td><?= $key + 1; ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']); ?></td>
                        <td><?= $row['durasi']; ?> bulan</td>
             <td>
    <?= $row['tanggal_masuk'] ? date('d-m-Y', strtotime($row['tanggal_masuk'])) : '<span class="text-danger">Belum diisi</span>'; ?>
</td>
<td>
    <?= $row['tanggal_keluar'] ? date('d-m-Y', strtotime($row['tanggal_keluar'])) : '<span class="text-danger">Belum diisi</span>'; ?>
</td>
<td>
    <?php
        if (!empty($row['tanggal_keluar'])) {
            $today = new DateTime();
            $checkout = new DateTime($row['tanggal_keluar']);
            $interval = $today->diff($checkout);
            if ($checkout >= $today) {
                echo $interval->format('%a hari');
            } else {
                echo '<span class="text-danger">Sudah Habis</span>';
            }
        } else {
            echo '<span class="text-warning">Tanggal keluar kosong</span>';
        }
    ?>
</td>
                        <td>
                            <a href="<?= site_url('penghuni/ubah/' . $row['id_pelanggan']); ?>" class="btn btn-warning btn-sm">Ubah</a>
                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="confirmDelete('<?= site_url('penghuni/hapus/' . $row['id_pelanggan']); ?>')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDelete(deleteUrl) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Yakin ingin menghapus pelanggan ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    willOpen: () => { Swal.showLoading(); }
                });
                window.location.href = deleteUrl;
            }
        });
    }

    $(document).ready(() => {
        setTimeout(() => { $('.alert').fadeOut('slow'); }, 5000);
    });
</script>
