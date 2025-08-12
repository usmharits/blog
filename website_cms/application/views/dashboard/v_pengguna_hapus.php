<div class="page-heading">
    <h3>Konfirmasi Hapus Pengguna</h3>
    <p class="text-subtitle text-muted">Penghapusan pengguna akan memindahkan semua artikel pengguna ke akun lain.</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title m-0">Hapus Pengguna & Pindahkan Artikel</h4>
                    <a href="<?= base_url('dashboard/pengguna'); ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <p class="mb-4">
                        <strong>Pengguna <span class="text-danger"><?= $pengguna_hapus->pengguna_nama; ?></span></strong> akan dihapus.  
                        Semua artikel yang ditulis oleh <strong><?= $pengguna_hapus->pengguna_nama; ?></strong> akan dipindahkan ke:
                    </p>

                    <form method="post" action="<?= base_url('dashboard/pengguna_hapus_aksi'); ?>">
                        <input type="hidden" name="pengguna_hapus" value="<?= $pengguna_hapus->pengguna_id; ?>">

                        <div class="form-group mb-4">
                            <label for="pengguna_tujuan">Pilih Pengguna Tujuan</label>
                            <select name="pengguna_tujuan" class="form-select" required>
                                <option value="">-- Pilih Pengguna --</option>
                                <?php foreach ($pengguna_lain as $pl) : ?>
                                    <option value="<?= $pl->pengguna_id; ?>">
                                        <?= $pl->pengguna_nama; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash"></i> Hapus Pengguna & Pindahkan Artikel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
