<div class="page-heading"><h3>Tambah Kategori Portfolio</h3></div>
<section class="section">
    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('dashboard/portfolio-kategori/aksi_tambah'); ?>" method="post">
                <div class="form-group mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</section>