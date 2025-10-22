<?php include('templates/header.php') ?>

<main class="app-main">

  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Halaman Stok Barang</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Stok Barang</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">

      <div class="row mb-4">
        <div class="col-md-3">
          <div class="card text-center border-success shadow-sm">
            <div class="card-body">
              <h6 class="text-success fw-bold">Total Barang</h6>
              <h3 class="fw-bold">128</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-warning shadow-sm">
            <div class="card-body">
              <h6 class="text-warning fw-bold">Stok Menipis</h6>
              <h3 class="fw-bold">9</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-danger shadow-sm">
            <div class="card-body">
              <h6 class="text-danger fw-bold">Stok Habis</h6>
              <h3 class="fw-bold">3</h3>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card text-center border-primary shadow-sm">
            <div class="card-body">
              <h6 class="text-primary fw-bold">Kategori Aktif</h6>
              <h3 class="fw-bold">5</h3>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="card-title mb-0">Daftar Stok Barang</h5>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
              <tr>
                <th style="width: 50px;">No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr>
                <td>1</td>
                <td>BRG001</td>
                <td>Laptop Lenovo</td>
                <td>Elektronik</td>
                <td>12</td>
                <td>Unit</td>
                <td><span class="badge bg-success">Tersedia</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>BRG002</td>
                <td>Kemeja Polos</td>
                <td>Pakaian</td>
                <td>4</td>
                <td>Pcs</td>
                <td><span class="badge bg-warning text-dark">Menipis</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>BRG003</td>
                <td>Mouse Wireless</td>
                <td>Elektronik</td>
                <td>0</td>
                <td>Unit</td>
                <td><span class="badge bg-danger">Habis</span></td>
              </tr>
              <tr>
                <td>4</td>
                <td>BRG004</td>
                <td>Celana Jeans</td>
                <td>Pakaian</td>
                <td>17</td>
                <td>Pcs</td>
                <td><span class="badge bg-success">Tersedia</span></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="card-footer text-muted text-end">
          <small>Update 20 January 2025</small>
        </div>
      </div>

    </div>
  </div>

</main>

<?php include('templates/footer.php') ?>
