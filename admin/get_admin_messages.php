<?php
require_once '../config/config.php';
requireAdmin();

header('Content-Type: application/json');

$conn = getConnection();
$order_id = (int)$_GET['order_id'];

// Get message count
$result = $conn->query("SELECT COUNT(*) as count FROM chat_messages WHERE order_id = $order_id");
$data = $result->fetch_assoc();

echo json_encode(['count' => (int)$data['count']]);
