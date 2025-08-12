<div class="container-fluid py-4">
  <div class="row mb-4">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">Welcome, <?= $this->session->userdata('name'); ?>!</h3>
          <p class="card-text">This is your admin dashboard. Use the sidebar to manage articles, categories, and users.</p>
        </div>
      </div>
    </div>
  </div>
  <!-- Example stats cards (replace with real data as needed) -->
  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-primary h-100">
        <div class="card-body">
          <h5 class="card-title">Articles</h5>
          <p class="card-text display-4">--</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-success h-100">
        <div class="card-body">
          <h5 class="card-title">Categories</h5>
          <p class="card-text display-4">--</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-info h-100">
        <div class="card-body">
          <h5 class="card-title">Users</h5>
          <p class="card-text display-4">--</p>
        </div>
      </div>
    </div>
  </div>
</div>
