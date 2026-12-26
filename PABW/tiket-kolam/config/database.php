<?php
// Sesuaikan jika user/password MySQL berbeda (bawaan XAMPP: root, tanpa password)
$db = new PDO('mysql:host=localhost;dbname=tiket_kolam;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
