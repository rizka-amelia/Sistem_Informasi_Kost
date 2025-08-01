<div class="container" style="margin: 120px auto;">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-header text-white" style="background-color: #90323D;">
                    <h4 class="mb-0">Tagihan Bulan <?= date('F Y') ?></h4>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('pesan_sukses')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('pesan_sukses'); ?></div>
                    <?php endif; ?>
                    <?php if ($kamar): ?>
                        <table class="table table-borderless mb-4">
                            <tr>
                                <th style="width: 40%;">Nomor Kamar</th>
                                <td><?= $kamar['no'] ?></td>
                            </tr>
                            <tr>
                                <th>Fasilitas</th>
                                <td><?= $kamar['fasilitas'] ?></td>
                            </tr>
                            <tr>
                                <th>Harga Kamar</th>
                                <td><span class="fw-bold text-success">Rp<?= number_format($kamar['harga'], 0, ',', '.') ?></span></td>
                            </tr>
                            <tr>
                                <th>Status Pembayaran</th>
                                <td>
                                    <?php if ($pembayaran && $pembayaran['status'] == 'Sudah Bayar'): ?>
                                        <span class="badge bg-success px-3 py-2">Sudah Bayar</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger px-3 py-2">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php if ($pembayaran && !empty($pembayaran['bukti_pembayaran'])): ?>
                            <tr>
                                <th>Bukti Pembayaran</th>
                                <td>
                                    <a href="<?= base_url('./../uploads/pembayaran/' . $pembayaran['bukti_pembayaran']) ?>" target="_blank">
                                        <img src="<?= base_url('./../uploads/pembayaran/' . $pembayaran['bukti_pembayaran']) ?>" width="120" class="img-thumbnail">
                                    </a>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </table>
                        <?php if (!$pembayaran || $pembayaran['status'] != 'Sudah Bayar'): ?>
                            <div class="alert alert-info mb-3">
                                Silakan upload bukti pembayaran untuk tagihan bulan ini.
                            </div>
                            <form method="post" enctype="multipart/form-data" action="<?= base_url('pembayaran/upload') ?>">
                                <input type="hidden" name="id_kamar" value="<?= $kamar['id_kamar'] ?>">
                                <input type="hidden" name="jumlah_pembayaran" value="<?= $kamar['harga'] ?>">
                                <input type="hidden" name="bulan" value="<?= date('m') ?>">
                                <input type="hidden" name="tahun" value="<?= date('Y') ?>">
                                <div class="mb-3">
                                    <label class="form-label">Bukti Pembayaran <span class="text-danger">*</span></label>
                                    <input type="file" name="bukti_pembayaran" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Upload Bukti</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning text-center mb-0">
                            Anda belum menempati kamar.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>