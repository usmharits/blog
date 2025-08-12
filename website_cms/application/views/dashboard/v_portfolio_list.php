<div class="page-heading">
    <h3>Manajemen Portfolio</h3>
    <p class="text-subtitle text-muted">Kelola semua proyek portfolio yang ditampilkan di website.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title">Daftar Portfolio</h4>
            <a href="<?php echo base_url('dashboard/portfolio/tambah'); ?>" class="btn btn-sm btn-success">
                <i class="fas fa-plus"></i> Tambah Portfolio Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="table-portfolio">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Gambar</th>
                            <th>Judul Proyek</th>
                            <th>Klien</th>
                            <th>Kategori</th>
                            <th>Tema</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($portfolio as $p) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <img src="<?= base_url('assets/portfolio_pict/' . $p->gambar_utama); ?>" width="100%">
                                </td>
                                <td><?= html_escape($p->judul); ?></td>
                                <td><?= html_escape($p->klien); ?></td>
                                <td><span class="badge bg-secondary"><?= $p->nama_kategori ? html_escape($p->nama_kategori) : 'Tidak ada kategori'; ?></span></td>
                                <td><span class="badge bg-primary"><?= ucfirst($p->tema); ?></span></td>
                                <td>
                                    <a href="<?= base_url('dashboard/portfolio/edit/' . $p->id); ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= base_url('dashboard/portfolio/hapus/' . $p->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus item ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if (count($portfolio) === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data portfolio ditambahkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>