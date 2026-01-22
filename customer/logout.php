<?php
require_once '../config/config.php';
requireLogin();

session_destroy();
redirect('index.php');
?>
