<?php include('templates/header.php') ?>

<main class="app-main">

  <div class="app-content-header bg-light border-bottom shadow-sm py-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      <div>
        <h3 class="mb-0"><i class="fas fa-layer-group text-primary me-2"></i>Manajemen Kategori</h3>
        <small class="text-muted">Kelola dan pantau semua kategori barang yang tersedia</small>
      </div>
      <button class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus me-1"></i> Tambah Kategori
      </button>
    </div>
  </div>

  <div class="app-content my-4">
    <div class="container-fluid">

      <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
          <div class="card text-center border-0 shadow-sm">
            <div class="card-body">
              <i class="fas fa-tv fa-2x text-primary mb-2"></i>
              <h6 class="fw-bold mb-0">Elektronik</h6>
              <small class="text-muted">25 produk</small>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center border-0 shadow-sm">
            <div class="card-body">
              <i class="fas fa-tshirt fa-2x text-success mb-2"></i>
              <h6 class="fw-bold mb-0">Pakaian</h6>
              <small class="text-muted">40 produk</small>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center border-0 shadow-sm">
            <div class="card-body">
              <i class="fas fa-blender fa-2x text-warning mb-2"></i>
              <h6 class="fw-bold mb-0">Peralatan Rumah</h6>
              <small class="text-muted">15 produk</small>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center border-0 shadow-sm">
            <div class="card-body">
              <i class="fas fa-heartbeat fa-2x text-danger mb-2"></i>
              <h6 class="fw-bold mb-0">Kesehatan</h6>
              <small class="text-muted">10 produk</small>
            </div>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-primary text-white">
          <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Kategori Lengkap</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light text-center">
                <tr>
                  <th>No</th>
                  <th>Kode</th>
                  <th>Nama Kategori</th>
                  <th>Jumlah Produk</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody class="text-center">
                <tr>
                  <td>1</td>
                  <td><span class="badge bg-secondary">PLS999</span></td>
                  <td>Elektronik</td>
                  <td>25</td>
                  <td><span class="badge bg-success">Aktif</span></td>
                  <td>
                    <button class="btn btn-outline-info btn-sm me-1"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-outline-warning btn-sm me-1"><i class="fas fa-pen"></i></button>
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>
                  <td><span class="badge bg-secondary">PLS999</span></td>
                  <td>Pakaian</td>
                  <td>40</td>
                  <td><span class="badge bg-success">Aktif</span></td>
                  <td>
                    <button class="btn btn-outline-info btn-sm me-1"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-outline-warning btn-sm me-1"><i class="fas fa-pen"></i></button>
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>3</td>
                  <td><span class="badge bg-secondary">PLS999</span></td>
                  <td>Peralatan Rumah</td>
                  <td>15</td>
                  <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                  <td>
                    <button class="btn btn-outline-info btn-sm me-1"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-outline-warning btn-sm me-1"><i class="fas fa-pen"></i></button>
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
                <tr>
                  <td>4</td>
                  <td><span class="badge bg-secondary">PLS999</span></td>
                  <td>Kesehatan</td>
                  <td>10</td>
                  <td><span class="badge bg-success">Aktif</span></td>
                  <td>
                    <button class="btn btn-outline-info btn-sm me-1"><i class="fas fa-eye"></i></button>
                    <button class="btn btn-outline-warning btn-sm me-1"><i class="fas fa-pen"></i></button>
                    <button class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card-footer text-end bg-light">
          <small class="text-muted">Total 4 kategori ditampilkan</small>
        </div>
      </div>

    </div>
  </div>

</main>

<?php include('templates/footer.php') ?>
