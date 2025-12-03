<div class="row">
    <div class="col-12">
        <h2>Selamat Datang, <?php echo htmlspecialchars($user['nama']); ?>!</h2>
        <p class="text-muted">Di Aplikasi Penggajian Karyawan</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-users"></i> Karyawan</h5>
                <h3>5</h3>
                <p class="card-text">Total Karyawan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-calendar-check"></i> Absensi</h5>
                <h3>120</h3>
                <p class="card-text">Absensi Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-money-bill-wave"></i> Gaji</h5>
                <h3>Rp 50.000.000</h3>
                <p class="card-text">Total Gaji Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Slip Gaji</h5>
                <h3>5</h3>
                <p class="card-text">Belum Dibayar</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Grafik Penggajian Bulanan</h5>
            </div>
            <div class="card-body">
                <p>Visualisasi grafik penggajian akan ditampilkan di sini.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="/karyawan/create" class="btn btn-primary btn-sm mb-2 w-100">Tambah Karyawan</a>
                <a href="/absensi/create" class="btn btn-success btn-sm mb-2 w-100">Input Absensi</a>
                <a href="/penggajian/create" class="btn btn-info btn-sm mb-2 w-100">Proses Gaji</a>
            </div>
        </div>
    </div>
</div>