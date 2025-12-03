<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Penggajian</h2>
    <a href="/penggajian/create" class="btn btn-primary">Proses Gaji Baru</a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Bulan/Tahun</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($penggajians as $index => $penggajian): ?>
            <tr>
                <td><?php echo $index + 1; ?></td>
                <td><?php echo htmlspecialchars($penggajian['nama_karyawan'] ?? 'N/A'); ?></td>
                <td><?php echo $penggajian['bulan'] . '/' . $penggajian['tahun']; ?></td>
                <td>Rp <?php echo number_format($penggajian['gaji_pokok'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($penggajian['tunjangan'], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($penggajian['potongan'], 0, ',', '.'); ?></td>
                <td><strong>Rp <?php echo number_format($penggajian['total_gaji'], 0, ',', '.'); ?></strong></td>
                <td>
                    <?php if ($penggajian['status_pembayaran'] === 'dibayar'): ?>
                        <span class="badge bg-success">Dibayar</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Belum Dibayar</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/penggajian/<?php echo $penggajian['id']; ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/penggajian/<?php echo $penggajian['id']; ?>/slip" class="btn btn-info btn-sm">Slip Gaji</a>
                    <a href="/penggajian/<?php echo $penggajian['id']; ?>/delete" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Yakin ingin menghapus data penggajian ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>