<div class="container" style="max-width: 800px; margin: 20px auto;">
    <h5>Tambah kamar</h5>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>No kamar</label>
            <input type="number" name="no" class="form-control" value="<?= set_value('no') ?>">
            <span class="text-danger small"><?= form_error('no') ?></span>
        </div>
        <div class="mb-3">
            <label>Fasilitas</label>
            <input type="text" name="fasilitas" class="form-control" value="<?= set_value('fasilitas') ?>">
            <span class="text-danger small"><?= form_error('fasilitas') ?></span>
        </div>
        <div class="mb-3">
            <label>Harga kamar</label>
            <input type="number" name="harga" class="form-control" value="<?= set_value('harga') ?>">
            <span class="text-danger small"><?= form_error('harga') ?></span>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Kosong">Kosong</option>
                <option value="Terisi">Terisi</option>
            </select>
            <span class="text-danger small"><?= form_error('status') ?></span>
        </div>
        <div class="mb-3">
            <label>Foto kamar</label>
            <input type="file" name="foto_kamar" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>