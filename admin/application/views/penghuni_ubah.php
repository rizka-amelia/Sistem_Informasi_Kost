<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h3>Ubah Data Penghuni</h3>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>
            
            <form method="post" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label for="nama_pelanggan">Nama Penghuni</label>
                    <input type="text" 
                           name="nama_pelanggan" 
                           id="nama_pelanggan"
                           class="form-control" 
                           value="<?= isset($pelanggan['nama_pelanggan']) ? htmlspecialchars($pelanggan['nama_pelanggan']) : ''; ?>"
                           required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="durasi">Durasi (bulan)</label>
                    <input type="number" 
                           name="durasi" 
                           id="durasi"
                           class="form-control" 
                           value="<?= isset($pelanggan['durasi']) ? htmlspecialchars($pelanggan['durasi']) : ''; ?>"
                           min="1"
                           required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="tanggal_masuk">Tanggal Masuk</label>
                    <input type="date" 
                           name="tanggal_masuk" 
                           id="tanggal_masuk"
                           class="form-control" 
                           value="<?= isset($pelanggan['tanggal_masuk']) ? $pelanggan['tanggal_masuk'] : ''; ?>"
                           required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="tanggal_keluar">Tanggal Keluar</label>
                    <input type="date" 
                           name="tanggal_keluar" 
                           id="tanggal_keluar"
                           class="form-control" 
                           value="<?= isset($pelanggan['tanggal_keluar']) ? $pelanggan['tanggal_keluar'] : ''; ?>"
                           required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?= site_url('penghuni'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Auto calculate tanggal keluar berdasarkan tanggal masuk + durasi
    $('#tanggal_masuk, #durasi').on('change', function() {
        var tanggalMasuk = $('#tanggal_masuk').val();
        var durasi = parseInt($('#durasi').val());
        
        if (tanggalMasuk && durasi > 0) {
            var date = new Date(tanggalMasuk);
            date.setMonth(date.getMonth() + durasi);
            
            var year = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0');
            var day = String(date.getDate()).padStart(2, '0');
            
            $('#tanggal_keluar').val(year + '-' + month + '-' + day);
        }
    });
});
</script>