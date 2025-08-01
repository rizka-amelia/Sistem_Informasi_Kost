<div class="container" style="max-width: 800px; margin: 20px auto;">
    <h5>Edit kamar</h5>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>No kamar</label>
            <input type="number" name="no" class="form-control" value="<?= set_value('no', $kamar['no']) ?>">
            <span class="text-danger small"><?= form_error('no') ?></span>
        </div>
        <div class="mb-3">
            <label>Fasilitas</label>
            <input type="text" name="fasilitas" class="form-control" value="<?= set_value('fasilitas', $kamar['fasilitas']) ?>">
            <span class="text-danger small"><?= form_error('fasilitas') ?></span>
        </div>
        <div class="mb-3">
            <label>Harga kamar</label>
            <input type="number" name="harga" class="form-control" value="<?= set_value('harga', $kamar['harga']) ?>">
            <span class="text-danger small"><?= form_error('harga') ?></span>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Kosong" <?= $kamar['status']=='Kosong'?'selected':'' ?>>Kosong</option>
                <option value="Terisi" <?= $kamar['status']=='Terisi'?'selected':'' ?>>Terisi</option>
            </select>
            <span class="text-danger small"><?= form_error('status') ?></span>
        </div>
        <div class="mb-3">
            <label>Foto kamar</label>
            <input type="file" name="foto_kamar" class="form-control">
            <?php if(!empty($kamar['foto_kamar'])): ?>
                <img src="<?= base_url('./../uploads/kamar/'.$kamar['foto_kamar']) ?>" width="120" class="mt-2">
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label>Pelanggan Penghuni</label>
            <select name="id_pelanggan" class="form-control">
                <option value="">-- Pilih Pelanggan --</option>
                <?php foreach($pelanggan as $p): ?>
                    <option value="<?= $p['id_pelanggan'] ?>" <?= (isset($kamar['id_pelanggan']) && $kamar['id_pelanggan']==$p['id_pelanggan'])?'selected':'' ?>>
                        <?= $p['nama_pelanggan'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
