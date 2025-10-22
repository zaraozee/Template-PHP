<?php include_once('templates/header.php'); ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Data Barang</h1>
        <a href="#" class="btn btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Export Data</a>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Barang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">245</div>
                    </div>
                    <i class="fas fa-box fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Stok Aman</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">190</div>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Stok Menipis</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">45</div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Barang</h6>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari barang..." style="width: 200px;">
                <select class="form-control form-control-sm">
                    <option>Semua Kategori</option>
                    <option>Elektronik</option>
                    <option>Alat Tulis</option>
                    <option>Pakaian</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td>Keyboard Mechanical</td>
                            <td>Elektronik</td>
                            <td>Rp 450.000</td>
                            <td>23</td>
                            <td><span class="badge bg-success text-white">Tersedia</span></td>
                        </tr>
                        <tr>
                            <td class="text-center">2</td>
                            <td>Mouse Wireless</td>
                            <td>Elektronik</td>
                            <td>Rp 180.000</td>
                            <td>7</td>
                            <td><span class="badge bg-warning text-white">Menipis</span></td>
                        </tr>
                        <tr>
                            <td class="text-center">3</td>
                            <td>Kemeja Putih</td>
                            <td>Pakaian</td>
                            <td>Rp 120.000</td>
                            <td>0</td>
                            <td><span class="badge bg-danger text-white">Habis</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include_once('templates/footer.php'); ?>
