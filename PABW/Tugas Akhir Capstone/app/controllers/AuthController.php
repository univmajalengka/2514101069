<?php
class AuthController {
    public function __construct(private PDO $db) {}

    public function admin() {
        $db = $this->db;
$baru = !$db->query('SELECT COUNT(*) FROM admin')->fetchColumn();
// Pembuatan admin pertama hanya boleh dari komputer server
if ($baru && !in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) exit('Buat akun admin dari komputer server.');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'masuk') {
        $u = trim($_POST['username'] ?? '');
        $pw = $_POST['password'] ?? '';
        if ($baru) {
            if ($u === '' || strlen($pw) < 8) $error = 'Isi username dan password minimal 8 karakter.';
            else {
                $db->prepare('INSERT INTO admin (username,password) VALUES (?,?)')
                   ->execute([$u, password_hash($pw, PASSWORD_DEFAULT)]);
                $baru = false;
            }
        }
        if (!$error) {
            $q = $db->prepare('SELECT password FROM admin WHERE username = ?');
            $q->execute([$u]);
            $hash = $q->fetchColumn();
            if ($hash && password_verify($pw, $hash)) {
                session_regenerate_id(true);
                $_SESSION['admin'] = true;
                header('Location: index.php?page=admin'); exit;
            }
            $error = 'Username atau password salah.';
        }
    } elseif ($aksi === 'keluar') {
        session_destroy();
        header('Location: index.php?page=admin'); exit;
    } elseif (!empty($_SESSION['admin'])) {
        $id = (int)($_POST['id'] ?? 0);
        if ($aksi === 'hapus') {
            $db->prepare('DELETE FROM pesanan WHERE id = ?')->execute([$id]);
        } elseif (in_array($aksi, ['Lunas', 'Batal'])) {
            $db->prepare('UPDATE pesanan SET status = ? WHERE id = ?')->execute([$aksi, $id]);
        }
        header('Location: index.php?page=admin'); exit;
    }
}
        require __DIR__ . '/../views/admin.php';
    }
}
