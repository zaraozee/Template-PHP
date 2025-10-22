<?php include('templates/header.php') ?>

<!--begin::App Main-->
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Halaman Data User</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">User</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">

      <!-- Statistik User -->
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card text-center border-primary shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-primary">Total User</h6>
              <h3 class="fw-bold">42</h3>
              <small class="text-muted">Semua pengguna terdaftar</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-success shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-success">Admin</h6>
              <h3 class="fw-bold">5</h3>
              <small class="text-muted">Pengguna dengan hak akses penuh</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-info shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-info">Staff</h6>
              <h3 class="fw-bold">20</h3>
              <small class="text-muted">Pengelola data dan transaksi</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-warning shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-warning">Customer</h6>
              <h3 class="fw-bold">17</h3>
              <small class="text-muted">Pengguna umum</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabel Data User -->
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Daftar User</h5>
          <button class="btn btn-light btn-sm">
            <i class="bi bi-person-plus-fill text-primary"></i> Tambah User
          </button>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th style="width: 50px;">No</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr>
                <td>1</td>
                <td>Choso Kamo</td>
                <td>Choso@domain.com</td>
                <td>Chosouwow</td>
                <td><span class="badge bg-success">Admin</span></td>
                <td><span class="badge bg-primary">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                  <button class="btn btn-sm btn-danger">Nonaktif</button>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>Nanami Kento</td>
                <td>Nanami@domain.com</td>
                <td>Nanamin11</td>
                <td><span class="badge bg-info text-dark">Staff</span></td>
                <td><span class="badge bg-primary">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                  <button class="btn btn-sm btn-danger">Nonaktif</button>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td>Geto Suguru</td>
                <td>Geto@domain.com</td>
                <td>GetSugurrr</td>
                <td><span class="badge bg-warning text-dark">Customer</span></td>
                <td><span class="badge bg-secondary">Tidak Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                  <button class="btn btn-sm btn-success">Aktifkan</button>
                </td>
              </tr>
              <tr>
                <td>4</td>
                <td>Gojo Satoru</td>
                <td>Gojo@domain.com</td>
                <td>satoruuu</td>
                <td><span class="badge bg-info text-dark">Staff</span></td>
                <td><span class="badge bg-primary">Aktif</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                  <button class="btn btn-sm btn-danger">Nonaktif</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="card-footer text-end text-muted">
          <small>Menampilkan 4 dari 42 user terdaftar</small>
        </div>
      </div>

    </div>
  </div>
  <!--end::App Content-->

</main>

<?php include('templates/footer.php') ?>
