<h4>Pemasukan</h4>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>Tanggal</th><th>Keterangan</th><th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($p = $pemasukan->fetch_assoc()): ?>
        <tr>
            <td><?= $p['tanggal'] ?></td>
            <td><?= $p['keterangan'] ?></td>
            <td>Rp <?= number_format($p['jumlah']) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<h4>Pengeluaran (Restock)</h4>
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>Tanggal</th><th>Nama Barang</th><th>Jumlah</th><th>Harga Satuan</th><th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($r = $pengeluaran->fetch_assoc()): ?>
        <tr>
            <td><?= $r['tanggal'] ?></td>
            <td><?= $r['nama_barang'] ?></td>
            <td><?= $r['jumlah'] ?></td>
            <td>Rp <?= number_format($r['harga']) ?></td>
            <td>Rp <?= number_format($r['jumlah'] * $r['harga']) ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<h4>Total & Saldo</h4>
<table class="table table-bordered">
    <tr><th>Total Pemasukan</th><td>Rp <?= number_format($total_pemasukan) ?></td></tr>
    <tr><th>Total Pengeluaran</th><td>Rp <?= number_format($total_pengeluaran) ?></td></tr>
    <tr><th>Saldo Akhir</th><td>Rp <?= number_format($saldo) ?></td></tr>
</table>
