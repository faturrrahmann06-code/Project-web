<?php
require_once __DIR__ . '/config/koneksi.php';
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: auth/login.php');
}
exit;
