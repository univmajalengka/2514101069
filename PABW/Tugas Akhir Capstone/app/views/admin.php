<?php kepala('Admin');
?>
<main class="lebar">
<?php if (empty($_SESSION['admin'])): ?>
  <form method="post" class="kartu">
    <h2><?= $baru ? 'Buat akun admin' : 'Masuk admin' ?></h2>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <?= csrf() ?>
    <label>Username<input name="username" required></label>
    <label>Password<input name="password" type="password" required></label>
    <button name="aksi" value="masuk"><?= $baru ? 'Buat akun' : 'Masuk' ?></button>
  </form>
<?php else: ?>
  <div class="kartu">
    <h2>Daftar pesanan</h2>
    <p>Pendapatan lunas: <strong><?= rp($db->query("SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='Lunas'")->fetchColumn()) ?></strong></p>
    <div class="geser"><table>
      <tr><th>Kode</th><th>Nama / HP</th><th>Tanggal</th><th>Dewasa/Anak</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
      <?php foreach ($db->query('SELECT p.*, k.nama AS kolam FROM pesanan p JOIN kolam k ON k.id = p.kolam_id ORDER BY p.id DESC') as $p): ?>
      <tr>
        <td><?= e($p['kode']) ?><br><?= e($p['kolam']) ?></td><td><?= e($p['nama']) ?><br><?= e($p['hp']) ?></td>
        <td><?= e($p['tanggal']) ?></td><td><?= $p['dewasa'] ?>/<?= $p['anak'] ?></td>
        <td><?= rp($p['total']) ?></td><td><?= e($p['status']) ?></td>
        <td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button name="aksi" value="Lunas">Lunas</button>
          <button name="aksi" value="Batal">Batal</button>
          <button name="aksi" value="hapus" data-judul="Hapus pesanan?" data-pesan="Data pesanan akan hilang dan tidak bisa dikembalikan." data-ya="Ya, hapus">Hapus</button>
        </form></td>
      </tr>
      <?php endforeach; ?>
    </table></div>
    <form method="post"><?= csrf() ?><button name="aksi" value="keluar">Keluar</button></form>
  </div>
<?php endif; ?>
</main>
<script src="konfirmasi.js"></script>
</body></html>
