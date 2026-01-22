<?php
require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$order_id = (int)$_GET['order_id'];

// Verify order belongs to customer
$stmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND customer_id = ?");
$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    echo json_encode(['error' => 'Unauthorized', 'count' => 0]);
    exit;
}

// Get message count
$result = $conn->query("SELECT COUNT(*) as count FROM chat_messages WHERE order_id = $order_id");
$data = $result->fetch_assoc();

echo json_encode(['count' => (int)$data['count']]);
