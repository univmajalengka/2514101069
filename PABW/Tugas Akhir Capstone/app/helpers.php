<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
function csrf() { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }
function cek_csrf() {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Sesi tidak valid, muat ulang halaman.');
}
function kepala($judul) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>' . e($judul) . '</title><link rel="stylesheet" href="style.css"></head><body>
<nav><a href="index.php">Tiket Renang Majalengka</a><a href="index.php?page=admin">Admin</a></nav>';
}
