<?php
// Set timezone Indonesia
date_default_timezone_set('Asia/Jakarta');

session_start();

// Base URL
define('BASE_URL', 'http://localhost/wo/');

// WhatsApp OTP Configuration
define('WA_NUMBER', '08978223198'); // Nomor WA untuk mengirim OTP
define('WA_API_URL', 'https://api.whatsapp.com/send'); // Ganti dengan API yang Anda gunakan

// Upload directories
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('GALLERY_DIR', UPLOAD_DIR . 'gallery/');
define('PAYMENT_DIR', UPLOAD_DIR . 'payments/');
define('PAKET_DIR', UPLOAD_DIR . 'paket/');

// Create upload directories if not exist
if (!file_exists(GALLERY_DIR)) {
    mkdir(GALLERY_DIR, 0777, true);
}
if (!file_exists(PAYMENT_DIR)) {
    mkdir(PAYMENT_DIR, 0777, true);
}
if (!file_exists(PAKET_DIR)) {
    mkdir(PAKET_DIR, 0777, true);
}

// Include database
require_once __DIR__ . '/database.php';

// Helper Functions
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['customer_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('customer/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('admin/login.php');
    }
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function generateOTP() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

function sanitize($data) {
    $conn = getConnection();
    return $conn->real_escape_string(trim($data));
}

function uploadFile($file, $directory, $allowed_types = ['jpg', 'jpeg', 'png', 'gif']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error uploading file'];
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $destination = $directory . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $new_filename];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

function deleteFile($filepath) {
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}
?>
