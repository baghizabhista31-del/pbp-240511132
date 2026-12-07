<?php
/* Jalankan berkala melalui Windows Task Scheduler atau cron.
   Contoh CLI: php C:\xampp\htdocs\kickbook_cirebon\cron\expire-bookings.php */
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../config/helpers.php';
expire_unpaid_bookings($pdo);
echo "Pemeriksaan booking kedaluwarsa selesai.\n";
