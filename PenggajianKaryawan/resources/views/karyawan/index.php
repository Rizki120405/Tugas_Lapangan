<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Karyawan</h2>
    <a href="/karyawan/create" class="btn btn-primary">Tambah Karyawan</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Gaji Pokok</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($karyawans as $index => $karyawan): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($karyawan['nip']); ?></td>
                <td><?php echo htmlspecialchars($karyawan['nama']); ?></td>
                <td><?php echo htmlspecialchars($karyawan['jabatan']); ?></td>
                <td><?php echo htmlspecialchars($karyawan['departemen']); ?></td>
                <td>Rp <?php echo number_format($karyawan['gaji_pokok'], 0, ',', '.'); ?></td>
                <td><?php echo date('d-m-Y', strtotime($karyawan['tanggal_masuk'])); ?></td>
                <td>
                    <a href="/karyawan/<?php echo $karyawan['id']; ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/karyawan/<?php echo $karyawan['id']; ?>/delete" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus karyawan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>