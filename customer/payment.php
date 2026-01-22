<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$order_id = (int)$_GET['order_id'];

// Verify order belongs to customer
$stmt = $conn->prepare("SELECT o.*, p.nama_paket FROM orders o JOIN paket_wedding p ON o.paket_id = p.id WHERE o.id = ? AND o.customer_id = ?");
$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    redirect('customer/dashboard.php');
}

// Check if payment exists
$stmt = $conn->prepare("SELECT * FROM payments WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$existing_payment = $stmt->get_result()->fetch_assoc();
$stmt->close();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode_pembayaran = sanitize($_POST['metode_pembayaran']);
    $jumlah_bayar = $order['total_harga'];
    
    // Handle file upload
    $bukti_pembayaran = null;
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadFile($_FILES['bukti_pembayaran'], PAYMENT_DIR, ['jpg', 'jpeg', 'png', 'pdf']);
        if ($upload_result['success']) {
            $bukti_pembayaran = $upload_result['filename'];
        } else {
            $error = $upload_result['message'];
        }
    }
    
    if (!$error) {
        if ($existing_payment) {
            // Update existing payment
            $stmt = $conn->prepare("
                UPDATE payments 
                SET metode_pembayaran = ?, jumlah_bayar = ?, bukti_pembayaran = ?, status_pembayaran = 'pending'
                WHERE order_id = ?
            ");
            $stmt->bind_param("sdsi", $metode_pembayaran, $jumlah_bayar, $bukti_pembayaran, $order_id);
        } else {
            // Insert new payment
            $stmt = $conn->prepare("
                INSERT INTO payments (order_id, metode_pembayaran, jumlah_bayar, bukti_pembayaran, status_pembayaran)
                VALUES (?, ?, ?, ?, 'pending')
            ");
            $stmt->bind_param("isds", $order_id, $metode_pembayaran, $jumlah_bayar, $bukti_pembayaran);
        }
        
        if ($stmt->execute()) {
            $message = 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.';
            
            // Update order status
            $conn->query("UPDATE orders SET status_order = 'paid' WHERE id = $order_id");
            
            header("refresh:2;url=dashboard.php");
        } else {
            $error = 'Gagal menyimpan pembayaran. Silakan coba lagi.';
        }
        $stmt->close();
    }
}

// Get settings
$settings = [];
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Perfect Wedding Organizer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .card h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }

        .order-summary {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .order-summary p {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #ddd;
        }

        .order-summary p:last-child {
            border-bottom: none;
            font-size: 1.3rem;
            font-weight: bold;
            color: #667eea;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .payment-method {
            border: 3px solid #ddd;
            padding: 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }

        .payment-method:hover {
            border-color: #667eea;
        }

        .payment-method.selected {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .payment-method input[type="radio"] {
            display: none;
        }

        .payment-method .icon {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .payment-info {
            background: #fff3cd;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid #ffc107;
        }

        .payment-info h3 {
            margin-bottom: 1rem;
            color: #856404;
        }

        .qris-code {
            text-align: center;
            margin: 1rem 0;
        }

        .qris-code img {
            max-width: 300px;
            border: 2px solid #ddd;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 2px dashed #ddd;
            border-radius: 10px;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <h1>💳 Pembayaran</h1>
        <p>Upload bukti pembayaran Anda</p>
    </header>

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="card">
            <h2>Ringkasan Pesanan</h2>
            <div class="order-summary">
                <p>
                    <span>Order ID:</span>
                    <strong>#<?= $order['id'] ?></strong>
                </p>
                <p>
                    <span>Paket:</span>
                    <strong><?= htmlspecialchars($order['nama_paket']) ?></strong>
                </p>
                <p>
                    <span>Tanggal Acara:</span>
                    <strong><?= date('d F Y', strtotime($order['tanggal_acara'])) ?></strong>
                </p>
                <p>
                    <span>Total Pembayaran:</span>
                    <strong><?= formatRupiah($order['total_harga']) ?></strong>
                </p>
            </div>
        </div>

        <div class="card">
            <h2>Pilih Metode Pembayaran</h2>
            <form method="POST" enctype="multipart/form-data" id="paymentForm">
                <div class="payment-methods">
                    <label class="payment-method">
                        <input type="radio" name="metode_pembayaran" value="qris" required 
                               onchange="showPaymentInfo('qris')">
                        <div class="icon">📱</div>
                        <strong>QRIS</strong>
                        <p>Scan & Pay</p>
                    </label>

                    <label class="payment-method">
                        <input type="radio" name="metode_pembayaran" value="transfer" required
                               onchange="showPaymentInfo('transfer')">
                        <div class="icon">🏦</div>
                        <strong>Transfer Bank</strong>
                        <p>Transfer Manual</p>
                    </label>
                </div>

                <!-- QRIS Info -->
                <div id="qrisInfo" class="payment-info" style="display: none;">
                    <h3>📱 Pembayaran via QRIS</h3>
                    <p>Scan QR Code berikut menggunakan aplikasi mobile banking atau e-wallet Anda:</p>
                    <div class="qris-code">
                        <img src="../uploads/qris.jpg" alt="QRIS Code" onerror="this.src='https://via.placeholder.com/300x300?text=QRIS+Code'">
                    </div>
                    <p><strong>Total: <?= formatRupiah($order['total_harga']) ?></strong></p>
                </div>

                <!-- Transfer Info -->
                <div id="transferInfo" class="payment-info" style="display: none;">
                    <h3>🏦 Pembayaran via Transfer Bank</h3>
                    <p><strong>Bank:</strong> <?= $settings['bank_account'] ?? 'BCA' ?></p>
                    <p><strong>Jumlah Transfer:</strong> <?= formatRupiah($order['total_harga']) ?></p>
                    <p style="color: #856404; margin-top: 1rem;">
                        ⚠️ Pastikan transfer sesuai dengan jumlah yang tertera
                    </p>
                </div>

                <div class="form-group">
                    <label for="bukti_pembayaran">Upload Bukti Pembayaran *</label>
                    <input type="file" id="bukti_pembayaran" name="bukti_pembayaran" 
                           accept="image/*,.pdf" required>
                    <small style="color: #666;">Format: JPG, PNG, atau PDF. Maksimal 5MB</small>
                </div>

                <button type="submit" class="btn">Kirim Bukti Pembayaran</button>
            </form>
        </div>
    </div>

    <script>
        function showPaymentInfo(method) {
            // Hide all payment info
            document.getElementById('qrisInfo').style.display = 'none';
            document.getElementById('transferInfo').style.display = 'none';
            
            // Remove all selected class
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Show selected payment info
            if (method === 'qris') {
                document.getElementById('qrisInfo').style.display = 'block';
            } else if (method === 'transfer') {
                document.getElementById('transferInfo').style.display = 'block';
            }
            
            // Add selected class to parent label
            event.currentTarget.parentElement.classList.add('selected');
        }
    </script>
</body>
</html>
