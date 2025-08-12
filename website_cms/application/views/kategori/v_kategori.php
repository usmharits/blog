<div class="page-heading">
  <h3>Category Data</h3>
  <p class="text-subtitle text-muted">Article categories available in the system</p>
</div>

<section class="section">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">Category List</h4>
      <a href="<?= base_url('dashboard/kategori_tambah'); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle"></i> Add Category
      </a>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover table-bordered mb-0">
          <thead class="thead-light">
            <tr>
              <th style="width: 5%">No</th>
              <th>Category Name</th>
              <th>Slug</th>
              <th style="width: 15%">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($kategori)) : ?>
              <?php $no = 1; foreach ($kategori as $k) : ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= htmlspecialchars($k->kategori_nama); ?></td>
                  <td><?= htmlspecialchars($k->kategori_slug); ?></td>
                  <td>
                    <a href="<?= base_url('dashboard/kategori_edit/' . $k->kategori_id); ?>" class="btn btn-warning btn-sm">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="<?= base_url('dashboard/kategori_hapus/' . $k->kategori_id); ?>" onclick="return confirm('Yakin Hapus Data Ini?')">
                        <a href="<?php echo base_url('dashboard/kategori_hapus/'.$k->kategori_id); ?>" onclick="return confirm('Yakin Hapus Data Ini?')">
    <button class="btn btn-sm btn-danger">
        <i class="bi bi-trash"></i>
    </button>
</a>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else : ?>
              <tr>
                <td colspan="4" class="text-center">There is no categorized data yet.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
