<?php kepala('E-Tiket');
?>
<main>
<?php if (!$p): ?>
  <form class="kartu" method="get" action="index.php">
    <h2>Cek tiket</h2>
    <?php if (!empty($_GET['kode'])): ?><p class="error">Tiket tidak ditemukan. Periksa kodenya.</p><?php endif; ?>
    <input type="hidden" name="page" value="tiket">
    <label>Kode tiket<input name="kode" required></label>
    <button>Cari tiket</button>
  </form>
<?php else: ?>
  <div class="kartu">
    <h2>E-tiket</h2>
    <p class="kode"><?= e($p['kode']) ?></p>
    <p>Kolam: <?= e($p['kolam']) ?><br>
    Nama: <?= e($p['nama']) ?><br>
    Tanggal: <?= date('d-m-Y', strtotime($p['tanggal'])) ?><br>
    Dewasa: <?= $p['dewasa'] ?>, Anak: <?= $p['anak'] ?><br>
    Total: <strong><?= rp($p['total']) ?></strong><br>
    Status: <?= e($p['status']) ?></p>
    <p>Tunjukkan kode ini dan bayar di loket.</p>
    <button onclick="window.print()">Cetak tiket</button>
    <?php if ($p['status'] !== 'Lunas'): ?>
    <form method="post" action="index.php?page=tiket">
      <?= csrf() ?><input type="hidden" name="kode" value="<?= e($p['kode']) ?>">
      <?php if ($p['status'] === 'Menunggu'): ?>
      <button name="aksi" value="batal" onclick="return confirm('Batalkan tiket ini?')">Batalkan tiket</button>
      <?php endif; ?>
      <button name="aksi" value="hapus" onclick="return confirm('Hapus pesanan ini? Tidak bisa dikembalikan.')">Hapus pesanan</button>
    </form>
    <?php endif; ?>
  </div>
<?php endif; ?>
</main>
</body></html>
