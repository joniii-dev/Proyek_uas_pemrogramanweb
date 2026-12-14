<?php
require '../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $_SESSION = [];
    session_destroy();
}
ke('login.php');
