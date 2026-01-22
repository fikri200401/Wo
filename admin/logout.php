<?php
require_once '../config/config.php';
requireAdmin();

session_destroy();
redirect('admin/login.php');
?>
