<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();
$order_id = (int)$_GET['id'];

$message = '';
$error = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = sanitize($_POST['status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status_order = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    
    if ($stmt->execute()) {
        $message = 'Status pesanan berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate status.';
    }
    $stmt->close();
}

// Handle DP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_dp'])) {
    $dp_verified = (int)$_POST['dp_verified'];
    
    $stmt = $conn->prepare("UPDATE orders SET dp_verified = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("ii", $dp_verified, $order_id);
    
    if ($stmt->execute()) {
        $message = $dp_verified ? 'Bukti DP berhasil diverifikasi!' : 'Verifikasi DP dibatalkan.';
    } else {
        $error = 'Gagal memverifikasi DP.';
    }
    $stmt->close();
}

// Get order details
$stmt = $conn->prepare("
    SELECT o.*, 
           c.nama as customer_name, c.no_telpon, c.email, c.alamat,
           p.nama_paket, p.fasilitas, p.harga as harga_paket,
           pay.status_pembayaran, pay.metode_pembayaran, pay.bukti_pembayaran
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding p ON o.paket_id = p.id
    LEFT JOIN payments pay ON o.id = pay.order_id
    WHERE o.id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    redirect('admin/orders.php');
}

// Get chat messages count
$unread_chat = $conn->query("SELECT COUNT(*) as count FROM chat_messages WHERE order_id = $order_id AND sender_type = 'customer' AND is_read = 0")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $order['id'] ?> - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
</head>
<body>
    <div class="admin-wrapper">
       <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <a href="orders.php" class="back-link">← Kembali ke Daftar Pesanan</a>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <div class="card">
                <h2>
                    <span>Detail Pesanan #<?= $order['id'] ?></span>
                    <span class="badge badge-<?= $order['status_order'] ?>"><?= strtoupper($order['status_order']) ?></span>
                </h2>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Customer</div>
                        <div class="info-value"><?= htmlspecialchars($order['customer_name']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">No. Telepon</div>
                        <div class="info-value"><?= htmlspecialchars($order['no_telpon']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?= htmlspecialchars($order['email']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pesanan</div>
                        <div class="info-value"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Detail Acara</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Paket Wedding</div>
                        <div class="info-value"><?= htmlspecialchars($order['nama_paket']) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Acara</div>
                        <div class="info-value"><?= date('d/m/Y', strtotime($order['tanggal_acara'])) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Jumlah Tamu</div>
                        <div class="info-value"><?= number_format($order['jumlah_tamu']) ?> orang</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Total Harga</div>
                        <div class="info-value"><?= formatRupiah($order['total_harga']) ?></div>
                    </div>
                </div>

                <div class="info-item" style="margin-top: 1rem;">
                    <div class="info-label">Lokasi Acara</div>
                    <div class="info-value"><?= nl2br(htmlspecialchars($order['lokasi_acara'])) ?></div>
                </div>

                <?php if ($order['catatan']): ?>
                <div class="info-item" style="margin-top: 1rem;">
                    <div class="info-label">Catatan Customer</div>
                    <div class="info-value"><?= nl2br(htmlspecialchars($order['catatan'])) ?></div>
                </div>
                <?php endif; ?>

                <div style="margin-top: 1.5rem;">
                    <strong>Fasilitas Paket:</strong>
                    <ul class="fasilitas-list">
                        <?php 
                        $fasilitas = explode(',', $order['fasilitas']);
                        foreach ($fasilitas as $item): 
                        ?>
                            <li><?= htmlspecialchars(trim($item)) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- BUKTI DP SECTION -->
            <?php if ($order['bukti_dp']): ?>
            <div class="card">
                <h2>
                    <span>📸 Bukti Transfer DP</span>
                    <?php if ($order['dp_verified']): ?>
                        <span class="badge badge-verified">✓ Terverifikasi</span>
                    <?php else: ?>
                        <span class="badge badge-unverified">⏳ Belum Diverifikasi</span>
                    <?php endif; ?>
                </h2>

                <div class="bukti-dp-container">
                    <?php 
                    $file_ext = strtolower(pathinfo($order['bukti_dp'], PATHINFO_EXTENSION));
                    if ($file_ext === 'pdf'): 
                    ?>
                        <p><strong>File PDF:</strong> <?= htmlspecialchars($order['bukti_dp']) ?></p>
                        <a href="../uploads/payments/<?= htmlspecialchars($order['bukti_dp']) ?>" target="_blank" class="btn btn-primary">
                            📄 Buka PDF
                        </a>
                    <?php else: ?>
                        <img src="../uploads/payments/<?= htmlspecialchars($order['bukti_dp']) ?>" alt="Bukti DP">
                        <br><br>
                        <a href="../uploads/payments/<?= htmlspecialchars($order['bukti_dp']) ?>" target="_blank" class="btn btn-primary">
                            🔍 Lihat Full Size
                        </a>
                    <?php endif; ?>

                    <div class="verification-actions">
                        <?php if (!$order['dp_verified']): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="dp_verified" value="1">
                            <button type="submit" name="verify_dp" class="btn btn-success">
                                ✓ Verifikasi Bukti DP
                            </button>
                        </form>
                        <?php else: ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="dp_verified" value="0">
                            <button type="submit" name="verify_dp" class="btn btn-warning">
                                ✗ Batalkan Verifikasi
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="card">
                <h2>📸 Bukti Transfer DP</h2>
                <div class="alert alert-error">
                    ⚠️ Customer belum mengupload bukti transfer DP
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <h2>Update Status Pesanan</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="status">Status Pesanan</label>
                        <select name="status" id="status">
                            <option value="pending" <?= $order['status_order'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="confirmed" <?= $order['status_order'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="paid" <?= $order['status_order'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                            <option value="completed" <?= $order['status_order'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= $order['status_order'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                </form>
            </div>

            <div class="card">
                <h2>
                    <span>Komunikasi</span>
                    <?php if ($unread_chat > 0): ?>
                        <span class="chat-notification"><?= $unread_chat ?> pesan baru</span>
                    <?php endif; ?>
                </h2>
                <a href="chat.php?order_id=<?= $order_id ?>" class="btn btn-primary">
                    💬 Buka Chat dengan Customer
                </a>
            </div>
        </main>
    </div>
</body>
</html>
