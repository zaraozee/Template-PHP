<?php include('templates/header.php') ?>

<!--begin::App Main-->
<main class="app-main">

  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Laporan Transaksi</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Laporan</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">

      <!-- Filter Laporan -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-light">
          <h6 class="mb-0 fw-bold">Filter Laporan Transaksi</h6>
        </div>
        <div class="card-body">
          <form class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Periode Awal</label>
              <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Periode Akhir</label>
              <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Kategori</label>
              <select class="form-select">
                <option selected>Semua</option>
                <option>Elektronik</option>
                <option>Pakaian</option>
                <option>Alat Rumah Tangga</option>
              </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Ringkasan Laporan -->
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card border-primary text-center shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-primary">Total Transaksi</h6>
              <h3 class="fw-bold">128</h3>
              <small class="text-muted">Dalam periode terpilih</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-success text-center shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-success">Total Pendapatan</h6>
              <h3 class="fw-bold">Rp 56.400.000</h3>
              <small class="text-muted">Semua transaksi selesai</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-warning text-center shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-warning">Transaksi Pending</h6>
              <h3 class="fw-bold">5</h3>
              <small class="text-muted">Menunggu konfirmasi</small>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card border-danger text-center shadow-sm">
            <div class="card-body">
              <h6 class="fw-bold text-danger">Transaksi Batal</h6>
              <h3 class="fw-bold">3</h3>
              <small class="text-muted">Tidak diproses</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabel Laporan -->
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Daftar Laporan Transaksi</h5>
          <div>
            <button class="btn btn-light btn-sm me-2"><i class="bi bi-file-earmark-excel text-success"></i> Excel</button>
            <button class="btn btn-light btn-sm"><i class="bi bi-file-earmark-pdf text-danger"></i> PDF</button>
          </div>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th style="width: 50px;">No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Kategori</th>
                <th>Total (Rp)</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr>
                <td>1</td>
                <td>TRX001</td>
                <td>01/10/2025</td>
                <td>Choso</td>
                <td>Elektronik</td>
                <td>5.400.000</td>
                <td><span class="badge bg-success">Selesai</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>TRX002</td>
                <td>03/10/2025</td>
                <td>Nanami</td>
                <td>Pakaian</td>
                <td>750.000</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>TRX003</td>
                <td>05/10/2025</td>
                <td>Geto Suguru</td>
                <td>Elektronik</td>
                <td>1.200.000</td>
                <td><span class="badge bg-danger">Batal</span></td>
              </tr>
              <tr>
                <td>4</td>
                <td>TRX004</td>
                <td>08/10/2025</td>
                <td>Gojo Satoru</td>
                <td>Alat Rumah Tangga</td>
                <td>1.850.000</td>
                <td><span class="badge bg-success">Selesai</span></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="card-footer text-end text-muted">
          <small>Menampilkan 4 dari 128 transaksi</small>
        </div>
      </div>

    </div>
  </div>
  <!--end::App Content-->

</main>

<?php include('templates/footer.php') ?>
