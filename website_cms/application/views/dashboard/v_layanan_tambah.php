<div class="page-heading"><h3>Tambah Layanan Baru</h3></div>
<section class="section">
    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('dashboard/layanan/aksi_tambah'); ?>" method="post">
                <div class="form-group mb-3"><label>Judul Layanan</label><input type="text" name="judul" class="form-control" required></div>
                <div class="form-group mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="4" required></textarea></div>
                <div class="form-group mb-3"><label>Ikon</label><input type="text" name="icon" class="form-control" placeholder="Contoh: bi-palette" required><small>Lihat nama ikon di <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>.</small></div>
                <div class="form-group mb-3"><label>Urutan</label><input type="number" name="urutan" class="form-control" value="0" required></div>
                <div class="form-group mb-3"><label>Status</label><select name="status" class="form-select"><option value="tampil">Tampil</option><option value="sembunyi">Sembunyi</option></select></div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</section>