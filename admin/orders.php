<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();

// Handle order status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize($_POST['status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status_order = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    $stmt->close();
    
    redirect('admin/orders.php');
}

// Get all orders
$orders = $conn->query("
    SELECT o.*, c.nama as customer_name, c.no_telpon, c.email,
           p.nama_paket, p.harga as harga_paket,
           pay.status_pembayaran
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding p ON o.paket_id = p.id
    LEFT JOIN payments pay ON o.id = pay.order_id
    ORDER BY o.created_at DESC
");

// Get statistics
$stats = $conn->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status_order = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status_order = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
        SUM(CASE WHEN status_order = 'paid' THEN 1 ELSE 0 END) as paid,
        SUM(CASE WHEN status_order = 'completed' THEN 1 ELSE 0 END) as completed,
        SUM(CASE WHEN status_order = 'cancelled' THEN 1 ELSE 0 END) as cancelled
    FROM orders
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        .empty-state {
            text-align: center;
            padding: 3rem;
        }
        
        .empty-state .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>📋 Kelola Pesanan</h1>
                <div class="admin-info">
                    <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon total">📊</div>
                    <div class="stat-info">
                        <h3>Total Pesanan</h3>
                        <p><?= $stats['total'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pending">⏳</div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <p><?= $stats['pending'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon confirmed">✅</div>
                    <div class="stat-info">
                        <h3>Confirmed</h3>
                        <p><?= $stats['confirmed'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon paid">💰</div>
                    <div class="stat-info">
                        <h3>Paid</h3>
                        <p><?= $stats['paid'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon completed">🎉</div>
                    <div class="stat-info">
                        <h3>Completed</h3>
                        <p><?= $stats['completed'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon cancelled">❌</div>
                    <div class="stat-info">
                        <h3>Cancelled</h3>
                        <p><?= $stats['cancelled'] ?></p>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="content-section">
                <h2>📋 Daftar Pesanan</h2>
                
                <!-- Filter Buttons -->
                <div class="filter-section">
                    <button class="filter-btn active" onclick="filterTable('all')">Semua</button>
                    <button class="filter-btn" onclick="filterTable('pending')">Pending</button>
                    <button class="filter-btn" onclick="filterTable('confirmed')">Confirmed</button>
                    <button class="filter-btn" onclick="filterTable('paid')">Paid</button>
                    <button class="filter-btn" onclick="filterTable('completed')">Completed</button>
                    <button class="filter-btn" onclick="filterTable('cancelled')">Cancelled</button>
                </div>
                
                <div class="table-wrapper">
                    <table id="ordersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Paket</th>
                                <th>Tanggal Acara</th>
                                <th>Total</th>
                                <th>Status Order</th>
                                <th>Status Payment</th>
                                <th>Bukti DP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($orders->num_rows > 0): ?>
                                <?php while ($order = $orders->fetch_assoc()): ?>
                                <tr data-status="<?= $order['status_order'] ?>">
                                    <td><strong>#<?= $order['id'] ?></strong></td>
                                    <td>
                                        <strong><?= htmlspecialchars($order['customer_name']) ?></strong><br>
                                        <small style="color: #666;">📱 <?= $order['no_telpon'] ?></small><br>
                                        <small style="color: #666;">📧 <?= $order['email'] ?></small>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($order['nama_paket']) ?></strong><br>
                                        <small style="color: #666;">👥 <?= $order['jumlah_tamu'] ?> tamu</small>
                                    </td>
                                    <td>
                                        <?= date('d M Y', strtotime($order['tanggal_acara'])) ?><br>
                                        <small style="color: #666;">📍 <?= htmlspecialchars(substr($order['lokasi_acara'], 0, 30)) ?>...</small>
                                    </td>
                                    <td><strong style="color: #28a745;"><?= formatRupiah($order['total_harga']) ?></strong></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <select name="status" class="status-select" onchange="this.form.submit()">
                                                <option value="pending" <?= $order['status_order'] === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                                <option value="confirmed" <?= $order['status_order'] === 'confirmed' ? 'selected' : '' ?>>✅ Confirmed</option>
                                                <option value="paid" <?= $order['status_order'] === 'paid' ? 'selected' : '' ?>>💰 Paid</option>
                                                <option value="completed" <?= $order['status_order'] === 'completed' ? 'selected' : '' ?>>🎉 Completed</option>
                                                <option value="cancelled" <?= $order['status_order'] === 'cancelled' ? 'selected' : '' ?>>❌ Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <?php if ($order['status_pembayaran']): ?>
                                            <span class="badge badge-<?= $order['status_pembayaran'] ?>">
                                                <?php 
                                                $payment_labels = [
                                                    'pending' => '⏳ Pending',
                                                    'verified' => '✅ Verified',
                                                    'rejected' => '❌ Rejected'
                                                ];
                                                echo $payment_labels[$order['status_pembayaran']] ?? ucfirst($order['status_pembayaran']);
                                                ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-pending">Belum Bayar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($order['bukti_dp']): ?>
                                            <a href="../uploads/payments/<?= htmlspecialchars($order['bukti_dp']) ?>" 
                                               target="_blank" 
                                               class="btn-action btn-view">
                                                📄 Lihat DP
                                            </a>
                                        <?php else: ?>
                                            <small style="color: #999;">Belum upload</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="order-detail.php?id=<?= $order['id'] ?>" 
                                           class="btn-action btn-view"
                                           title="Lihat Detail">
                                            👁️ Detail
                                        </a>
                                        <a href="chat.php?order_id=<?= $order['id'] ?>" 
                                           class="btn-action btn-chat"
                                           title="Chat dengan Customer">
                                            💬 Chat
                                        </a>
                                        <?php if ($order['status_pembayaran']): ?>
                                            <a href="payments.php" 
                                               class="btn-action btn-edit"
                                               title="Lihat Pembayaran">
                                                💰 Payment
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="empty-state">
                                        <div class="empty-state-icon">📭</div>
                                        <h3>Belum ada pesanan</h3>
                                        <p>Pesanan dari customer akan muncul di sini</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterTable(status) {
            const table = document.getElementById('ordersTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter rows
            for (let row of rows) {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    const rowStatus = row.getAttribute('data-status');
                    row.style.display = rowStatus === status ? '' : 'none';
                }
            }
        }
    </script>
</body>
</html>
