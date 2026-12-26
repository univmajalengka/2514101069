<?php
class BookingController {
    public function __construct(private PDO $db) {}

    public function pesan() {
        $db = $this->db;
        $kolam = $db->query('SELECT * FROM kolam ORDER BY id')->fetchAll(PDO::FETCH_UNIQUE);
        $libur = $db->query('SELECT tanggal FROM libur')->fetchAll(PDO::FETCH_COLUMN);
        $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $idk = (int)($_POST['kolam'] ?? 0);
    $hp = trim($_POST['hp'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $dewasa = (int)($_POST['dewasa'] ?? 0);
    $anak = (int)($_POST['anak'] ?? 0);
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (!isset($kolam[$idk])) $error = 'Pilih kolam renang.';
    elseif ($nama === '' || strlen($nama) > 100) $error = 'Isi nama pemesan (maksimal 100 karakter).';
    elseif (!preg_match('/^[0-9]{9,15}$/', $hp)) $error = 'Nomor HP harus 9-15 angka.';
    elseif (!$d || $d->format('Y-m-d') !== $tanggal || $tanggal < date('Y-m-d')) $error = 'Pilih tanggal hari ini atau sesudahnya.';
    elseif ($dewasa < 0 || $anak < 0 || $dewasa + $anak < 1 || $dewasa + $anak > 50) $error = 'Jumlah tiket harus 1-50.';
    else {
        $kode = strtoupper(bin2hex(random_bytes(6)));
        $j = ($d->format('N') >= 6 || in_array($tanggal, $libur)) ? 'akhir' : 'biasa';
        $total = $dewasa * $kolam[$idk]['dewasa_'.$j] + $anak * $kolam[$idk]['anak_'.$j];
        $db->prepare('INSERT INTO pesanan (kode,kolam_id,nama,hp,tanggal,dewasa,anak,total) VALUES (?,?,?,?,?,?,?,?)')
           ->execute([$kode, $idk, $nama, $hp, $tanggal, $dewasa, $anak, $total]);
        header('Location: index.php?page=tiket&kode=' . $kode);
        exit;
    }
}
        require __DIR__ . '/../views/home.php';
    }

    public function tiket() {
        $db = $this->db;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            cek_csrf();
            $kode = $_POST['kode'] ?? '';
            if (($_POST['aksi'] ?? '') === 'batal') {
                $db->prepare("UPDATE pesanan SET status='Batal' WHERE kode=? AND status='Menunggu'")->execute([$kode]);
                header('Location: index.php?page=tiket&kode=' . urlencode($kode)); exit;
            }
            // Tiket lunas tidak boleh dihapus pengunjung
            $db->prepare("DELETE FROM pesanan WHERE kode=? AND status<>'Lunas'")->execute([$kode]);
            header('Location: index.php?page=tiket'); exit;
        }
$q = $db->prepare('SELECT p.*, k.nama AS kolam FROM pesanan p JOIN kolam k ON k.id = p.kolam_id WHERE p.kode = ?');
$q->execute([$_GET['kode'] ?? '']);
$p = $q->fetch();
        require __DIR__ . '/../views/tiket.php';
    }
}
