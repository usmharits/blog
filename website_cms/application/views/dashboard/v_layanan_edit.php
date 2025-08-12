<div class="page-heading"><h3>Edit Layanan</h3></div>
<section class="section">
    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('dashboard/layanan/aksi_update'); ?>" method="post">
                <input type="hidden" name="id" value="<?= $layanan->id; ?>">
                <div class="form-group mb-3"><label>Judul Layanan</label><input type="text" name="judul" class="form-control" value="<?= $layanan->judul_layanan; ?>" required></div>
                <div class="form-group mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="4" required><?= $layanan->deskripsi_layanan; ?></textarea></div>
                <div class="form-group mb-3"><label>Ikon</label><input type="text" name="icon" class="form-control" value="<?= $layanan->icon_layanan; ?>" required><small>Lihat nama ikon di <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>.</small></div>
                <div class="form-group mb-3"><label>Urutan</label><input type="number" name="urutan" class="form-control" value="<?= $layanan->urutan; ?>" required></div>
                <div class="form-group mb-3"><label>Status</label><select name="status" class="form-select"><option value="tampil" <?= ($layanan->status == 'tampil') ? 'selected' : ''; ?>>Tampil</option><option value="sembunyi" <?= ($layanan->status == 'sembunyi') ? 'selected' : ''; ?>>Sembunyi</option></select></div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</section>