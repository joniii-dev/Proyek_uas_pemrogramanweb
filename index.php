<?php
session_start();
header('Location: ' . (isset($_SESSION['user']) ? 'pages/dashboard.php' : 'auth/login.php'));
exit;
