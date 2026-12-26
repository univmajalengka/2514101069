<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/app/helpers.php';
require __DIR__ . '/app/controllers/BookingController.php';
require __DIR__ . '/app/controllers/AuthController.php';

switch ($_GET['page'] ?? 'home') {
    case 'tiket': (new BookingController($db))->tiket(); break;
    case 'admin': (new AuthController($db))->admin(); break;
    default:      (new BookingController($db))->pesan();
}
