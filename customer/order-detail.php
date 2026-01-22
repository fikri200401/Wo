<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$order_id = (int)$_GET['id'];

$message = '';
$error = '';

// Handle upload bukti DP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_dp'])) {
    if (isset($_FILES['bukti_dp']) && $_FILES['bukti_dp']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['bukti_dp']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $newname = 'dp_' . $order_id . '_' . time() . '.' . $ext;
            $upload_path = '../uploads/payments/' . $newname;
            
            if (move_uploaded_file($_FILES['bukti_dp']['tmp_name'], $upload_path)) {
                $stmt = $conn->prepare("UPDATE orders SET bukti_dp = ? WHERE id = ? AND customer_id = ?");
                $stmt->bind_param("sii", $newname, $order_id, $customer_id);
                
                if ($stmt->execute()) {
                    $message = 'Bukti DP berhasil diupload! Admin akan segera memverifikasi.';
                } else {
                    $error = 'Gagal menyimpan data ke database.';
                }
                $stmt->close();
            } else {
                $error = 'Gagal mengupload file.';
            }
        } else {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
        }
    } else {
        $error = 'Silakan pilih file terlebih dahulu.';
    }
}

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, p.nama_paket, p.fasilitas, p.harga,
           pay.status_pembayaran, pay.metode_pembayaran, pay.bukti_pembayaran
    FROM orders o
    JOIN paket_wedding p ON o.paket_id = p.id
    LEFT JOIN payments pay ON o.id = pay.order_id
    WHERE o.id = ? AND o.customer_id = ?
");
$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    redirect('customer/dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $order['id'] ?> - Perfect Wedding Organizer</title>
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

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }

        .card h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-item {
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .info-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .info-value {
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #d1ecf1; color: #0c5460; }
        .badge-paid { background: #d4edda; color: #155724; }
        .badge-completed { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .badge-verified { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }

        .fasilitas-list {
            list-style: none;
            margin: 1rem 0;
        }

        .fasilitas-list li {
            padding: 0.8rem;
            border-bottom: 1px solid #eee;
        }

        .fasilitas-list li:before {
            content: "✓";
            color: #667eea;
            font-weight: bold;
            margin-right: 1rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .upload-form {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #333;
        }

        .form-group input[type="file"] {
            width: 100%;
            padding: 0.8rem;
            border: 2px dashed #667eea;
            border-radius: 10px;
            background: white;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 2rem;
        }

        .timeline-item:before {
            content: "";
            position: absolute;
            left: -1.5rem;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
        }

        .timeline-item:after {
            content: "";
            position: absolute;
            left: -1.45rem;
            top: 12px;
            width: 2px;
            height: calc(100% - 12px);
            background: #ddd;
        }

        .timeline-item:last-child:after {
            display: none;
        }

        .timeline-date {
            font-size: 0.85rem;
            color: #666;
        }

        .timeline-content {
            font-weight: bold;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Detail Pesanan #<?= $order['id'] ?></h1>
        <p>Informasi lengkap pesanan Anda</p>
    </header>

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <!-- Order Status -->
        <div class="card">
            <h2>Status Pesanan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Status Pesanan</div>
                    <div class="info-value">
                        <span class="badge badge-<?= $order['status_order'] ?>">
                            <?= ucfirst($order['status_order']) ?>
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status Pembayaran</div>
                    <div class="info-value">
                        <?php if ($order['status_pembayaran']): ?>
                            <span class="badge badge-<?= $order['status_pembayaran'] ?>">
                                <?= ucfirst($order['status_pembayaran']) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge badge-pending">Belum Bayar</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <?php if ($order['status_order'] === 'confirmed' && !$order['bukti_dp']): ?>
                    <a href="#upload-dp" class="btn btn-success">
                        💰 Upload Bukti DP
                    </a>
                <?php endif; ?>
                
                <?php if ($order['status_order'] === 'confirmed' && !$order['status_pembayaran']): ?>
                    <a href="payment.php?order_id=<?= $order['id'] ?>" class="btn btn-success">
                        💳 Bayar Pelunasan
                    </a>
                <?php endif; ?>
                
                <a href="chat.php?order_id=<?= $order['id'] ?>" class="btn btn-primary">
                    💬 Chat dengan Admin
                </a>
            </div>
        </div>

        <!-- Upload Bukti DP -->
        <?php if ($order['status_order'] === 'confirmed'): ?>
        <div class="card" id="upload-dp">
            <h2>💰 Bukti Down Payment (DP)</h2>
            
            <?php if ($order['bukti_dp']): ?>
                <div class="info-item">
                    <div class="info-label">Status DP</div>
                    <div class="info-value">
                        <span class="badge badge-verified">Sudah Upload ✓</span>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <a href="../uploads/payments/<?= $order['bukti_dp'] ?>" target="_blank" class="btn btn-primary">
                        📄 Lihat Bukti DP
                    </a>
                </div>
                <p style="margin-top: 1rem; color: #666; font-size: 0.9rem;">
                    ℹ️ Bukti DP Anda sedang diverifikasi oleh admin. Silakan tunggu konfirmasi.
                </p>
            <?php else: ?>
                <p style="margin-bottom: 1rem; color: #666;">
                    Silakan upload bukti transfer Down Payment (DP) sebesar <strong><?= formatRupiah($order['total_harga'] * 0.3) ?></strong> (30% dari total harga).
                </p>
                
                <div class="upload-form">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="bukti_dp">Pilih File Bukti Transfer (JPG, PNG, PDF - Max 2MB)</label>
                            <input type="file" id="bukti_dp" name="bukti_dp" accept=".jpg,.jpeg,.png,.pdf" required>
                        </div>
                        
                        <div class="info-item" style="margin-bottom: 1rem;">
                            <div class="info-label">Jumlah DP yang harus dibayar</div>
                            <div class="info-value" style="font-size: 1.3rem; color: #28a745;">
                                <?= formatRupiah($order['total_harga'] * 0.3) ?>
                            </div>
                            <small style="color: #666;">30% dari total harga: <?= formatRupiah($order['total_harga']) ?></small>
                        </div>
                        
                        <button type="submit" name="upload_dp" class="btn btn-success">
                            📤 Upload Bukti DP
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Order Details -->
        <div class="card">
            <h2>Detail Pesanan</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Order ID</div>
                    <div class="info-value">#<?= $order['id'] ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Pesan</div>
                    <div class="info-value"><?= date('d F Y', strtotime($order['created_at'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Acara</div>
                    <div class="info-value"><?= date('d F Y', strtotime($order['tanggal_acara'])) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jumlah Tamu</div>
                    <div class="info-value"><?= $order['jumlah_tamu'] ?> orang</div>
                </div>
            </div>

            <div class="info-item" style="margin-top: 1rem;">
                <div class="info-label">Lokasi Acara</div>
                <div class="info-value"><?= htmlspecialchars($order['lokasi_acara']) ?></div>
            </div>

            <?php if ($order['catatan']): ?>
            <div class="info-item" style="margin-top: 1rem;">
                <div class="info-label">Catatan</div>
                <div class="info-value"><?= nl2br(htmlspecialchars($order['catatan'])) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Package Details -->
        <div class="card">
            <h2>Paket Wedding</h2>
            <h3 style="color: #667eea; margin-bottom: 1rem;"><?= htmlspecialchars($order['nama_paket']) ?></h3>
            
            <div class="info-item">
                <div class="info-label">Harga Paket</div>
                <div class="info-value" style="font-size: 1.5rem; color: #667eea;">
                    <?= formatRupiah($order['total_harga']) ?>
                </div>
            </div>

            <h4 style="margin: 1.5rem 0 1rem;">Fasilitas yang Didapatkan:</h4>
            <ul class="fasilitas-list">
                <?php 
                $fasilitas = explode(',', $order['fasilitas']);
                foreach ($fasilitas as $item): 
                ?>
                    <li><?= htmlspecialchars(trim($item)) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Payment Info -->
        <?php if ($order['metode_pembayaran']): ?>
        <div class="card">
            <h2>Informasi Pembayaran</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value"><?= strtoupper($order['metode_pembayaran']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="badge badge-<?= $order['status_pembayaran'] ?>">
                            <?= ucfirst($order['status_pembayaran']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <?php if ($order['bukti_pembayaran']): ?>
            <div style="margin-top: 1rem;">
                <div class="info-label">Bukti Pembayaran</div>
                <a href="../uploads/payments/<?= $order['bukti_pembayaran'] ?>" target="_blank" class="btn btn-primary">
                    📄 Lihat Bukti Pembayaran
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Timeline -->
        <div class="card">
            <h2>Timeline Pesanan</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></div>
                    <div class="timeline-content">Pesanan dibuat</div>
                </div>
                
                <?php if ($order['status_order'] !== 'pending'): ?>
                <div class="timeline-item">
                    <div class="timeline-date"><?= date('d M Y H:i', strtotime($order['updated_at'])) ?></div>
                    <div class="timeline-content">Status: <?= ucfirst($order['status_order']) ?></div>
                </div>
                <?php endif; ?>
                
                <?php if ($order['status_pembayaran'] === 'verified'): ?>
                <div class="timeline-item">
                    <div class="timeline-date"><?= date('d M Y H:i', strtotime($order['updated_at'])) ?></div>
                    <div class="timeline-content">Pembayaran diverifikasi ✓</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
