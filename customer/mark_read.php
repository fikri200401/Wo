<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$order_id = (int)$_GET['order_id'];
$type = $_GET['type'] ?? 'customer';

// Verify order belongs to customer
$stmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND customer_id = ?");
$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($order) {
    // Mark admin messages as read
    $conn->query("UPDATE chat_messages SET is_read = 1 WHERE order_id = $order_id AND sender_type = 'admin'");
}
