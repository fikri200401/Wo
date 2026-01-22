<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();
$order_id = (int)$_GET['order_id'];

// Mark customer messages as read
$conn->query("UPDATE chat_messages SET is_read = 1 WHERE order_id = $order_id AND sender_type = 'customer'");
