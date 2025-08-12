<div class="container-fluid py-4">
  <div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
      <h3 class="mb-0">Article Management</h3>
      <a href="<?= base_url('admin/article/create'); ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Add Article</a>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Title</th>
                  <th>Category</th>
                  <th>Author</th>
                  <th>Created</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($articles)): $no=1; foreach ($articles as $article): ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($article->title); ?></td>
                    <td><?= htmlspecialchars($article->category_name); ?></td>
                    <td><?= htmlspecialchars($article->author_name); ?></td>
                    <td><?= date('d M Y', strtotime($article->created_at)); ?></td>
                    <td>
                      <a href="<?= base_url('admin/article/edit/'.$article->id); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                      <a href="<?= base_url('admin/article/delete/'.$article->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this article?')"><i class="bi bi-trash"></i></a>
                    </td>
                  </tr>
                <?php endforeach; else: ?>
                  <tr><td colspan="6" class="text-center">No articles found.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
