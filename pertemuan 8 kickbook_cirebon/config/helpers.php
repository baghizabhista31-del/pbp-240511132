<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rupiah($amount) { return 'Rp' . number_format((float)$amount, 0, ',', '.'); }
function redirect($url) { header("Location: $url"); exit; }
function is_admin() { return !empty($_SESSION['admin_id']); }
function require_admin() { if (!is_admin()) redirect('login.php'); }
function set_flash($message, $type='success') { $_SESSION['flash'] = ['message'=>$message, 'type'=>$type]; }
function get_flash() { $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $flash; }
/* Expiration is enforced by the server, not by the browser countdown. */
function expire_unpaid_bookings(PDO $pdo) {
    $pdo->exec("UPDATE bookings SET status='cancelled', payment_status='expired'
      WHERE status='pending_payment' AND dp_deadline IS NOT NULL AND dp_deadline < NOW()");
}
function booking_dp($total) { return (int)ceil($total * 0.5); }
