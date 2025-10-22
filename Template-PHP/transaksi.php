<?php include('templates/header.php') ?>

<!--begin::App Main-->
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Halaman Transaksi</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Transaksi</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">

      <!-- Ringkasan Transaksi -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card text-center border-primary shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-primary">Total Transaksi Hari Ini</h6>
              <h3 class="fw-bold">32</h3>
              <small class="text-muted">22 Oktober 2025</small>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center border-success shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-success">Transaksi Selesai</h6>
              <h3 class="fw-bold">28</h3>
              <small class="text-muted">Status sukses</small>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-center border-danger shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-danger">Transaksi Batal</h6>
              <h3 class="fw-bold">4</h3>
              <small class="text-muted">Dibatalkan oleh pengguna</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Filter Pencarian -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
          <h6 class="mb-0 fw-bold">Filter Transaksi</h6>
        </div>
        <div class="card-body">
          <form class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Tanggal Awal</label>
              <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Tanggal Akhir</label>
              <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select class="form-select">
                <option selected>Semua</option>
                <option>Selesai</option>
                <option>Batal</option>
                <option>Pending</option>
              </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Tabel Transaksi -->
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="card-title mb-0">Daftar Transaksi</h5>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th style="width: 50px;">No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Total (Rp)</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr>
                <td>1</td>
                <td>TRX001</td>
                <td>22/10/2025</td>
                <td>Choso</td>
                <td>2.500.000</td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                </td>
              </tr>
              <tr>
                <td>2</td>
                <td>TRX002</td>
                <td>22/10/2025</td>
                <td>Nanami</td>
                <td>850.000</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                </td>
              </tr>
              <tr>
                <td>3</td>
                <td>TRX003</td>
                <td>21/10/2025</td>
                <td>Geto</td>
                <td>1.200.000</td>
                <td><span class="badge bg-danger">Batal</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                </td>
              </tr>
              <tr>
                <td>4</td>
                <td>TRX004</td>
                <td>21/10/2025</td>
                <td>Gojo</td>
                <td>3.100.000</td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td>
                  <button class="btn btn-sm btn-info text-white">Detail</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="card-footer text-end text-muted">
          <small>Menampilkan 4 dari 32 transaksi</small>
        </div>
      </div>

    </div>
  </div>
  <!--end::App Content-->

</main>

<?php include('templates/footer.php') ?>
