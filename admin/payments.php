<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();

// Handle payment verification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['verify_payment'])) {
        $payment_id = (int)$_POST['payment_id'];
        $admin_id = $_SESSION['admin_id'];
        
        $stmt = $conn->prepare("
            UPDATE payments 
            SET status_pembayaran = 'verified', verified_at = NOW(), verified_by = ?
            WHERE id = ?
        ");
        $stmt->bind_param("ii", $admin_id, $payment_id);
        $stmt->execute();
        
        // Update order status
        $conn->query("UPDATE orders o JOIN payments p ON o.id = p.order_id SET o.status_order = 'confirmed' WHERE p.id = $payment_id");
        
        // Get customer phone for notification
        $result = $conn->query("
            SELECT c.no_telpon, p.order_id 
            FROM payments p 
            JOIN orders o ON p.order_id = o.id 
            JOIN customers c ON o.customer_id = c.id 
            WHERE p.id = $payment_id
        ");
        $row = $result->fetch_assoc();
        
        require_once '../includes/whatsapp.php';
        notifyCustomerPayment($row['no_telpon'], 'verified', $row['order_id']);
        
        $stmt->close();
    } elseif (isset($_POST['reject_payment'])) {
        $payment_id = (int)$_POST['payment_id'];
        $keterangan = sanitize($_POST['keterangan']);
        
        $stmt = $conn->prepare("
            UPDATE payments 
            SET status_pembayaran = 'rejected', keterangan = ?
            WHERE id = ?
        ");
        $stmt->bind_param("si", $keterangan, $payment_id);
        $stmt->execute();
        
        // Get customer phone for notification
        $result = $conn->query("
            SELECT c.no_telpon, p.order_id 
            FROM payments p 
            JOIN orders o ON p.order_id = o.id 
            JOIN customers c ON o.customer_id = c.id 
            WHERE p.id = $payment_id
        ");
        $row = $result->fetch_assoc();
        
        require_once '../includes/whatsapp.php';
        notifyCustomerPayment($row['no_telpon'], 'rejected', $row['order_id']);
        
        $stmt->close();
    }
    
    redirect('admin/payments.php');
}

// Get all payments
$payments = $conn->query("
    SELECT p.*, o.id as order_id, o.bukti_dp, c.nama as customer_name, c.no_telpon,
           pw.nama_paket, a.nama as verified_by_name
    FROM payments p
    JOIN orders o ON p.order_id = o.id
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding pw ON o.paket_id = pw.id
    LEFT JOIN admin a ON p.verified_by = a.id
    ORDER BY p.tanggal_bayar DESC
");

// Get orders with DP (belum ada di payments)
$dp_orders = $conn->query("
    SELECT o.id as order_id, o.bukti_dp, o.created_at, o.total_harga,
           c.nama as customer_name, c.no_telpon,
           pw.nama_paket
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding pw ON o.paket_id = pw.id
    WHERE o.bukti_dp IS NOT NULL AND o.status_order = 'confirmed'
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        /* Filter Section */

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: block;
            padding: 1rem 2rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }

        /* Main Content */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
            background: #f5f7fa;
        }

        .top-bar {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .top-bar h1 {
            color: #333;
            font-size: 1.8rem;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-info span {
            color: #666;
            font-weight: 500;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            font-size: 2.5rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }

        .stat-icon.pending { background: #fff3cd; }
        .stat-icon.verified { background: #d4edda; }
        .stat-icon.rejected { background: #f8d7da; }
        .stat-icon.total { background: #e3f2fd; }

        .stat-info h3 {
            font-size: 0.9rem;
            color: #666;
            font-weight: 500;
        }

        .stat-info p {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            margin-top: 0.3rem;
        }

        /* Content Section */
        .content-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .content-section h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        /* Filter Section */
        .filter-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.6rem 1.2rem;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
        }

        /* Table Styles */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: white;
            white-space: nowrap;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-verified { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }

        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 0.5rem;
            font-size: 0.85rem;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-view { 
            background: #667eea; 
            color: white; 
        }

        .btn-view:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }

        .btn-verify { 
            background: #28a745; 
            color: white; 
        }

        .btn-verify:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-delete { 
            background: #dc3545; 
            color: white; 
        }

        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-logout {
            padding: 0.7rem 1.5rem;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #c82333;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.6);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 5px 30px rgba(0,0,0,0.3);
        }

        .modal-content h3 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }

        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }

        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.85rem;
            }

            th, td {
                padding: 0.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
        <div class="main-content">
            <div class="top-bar">
                <h1>💰 Kelola Pembayaran</h1>
                <div class="admin-info">
                    <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <?php
            // Get statistics
            $stats = $conn->query("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status_pembayaran = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status_pembayaran = 'verified' THEN 1 ELSE 0 END) as verified,
                    SUM(CASE WHEN status_pembayaran = 'rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN status_pembayaran = 'verified' THEN jumlah_bayar ELSE 0 END) as total_verified
                FROM payments
            ")->fetch_assoc();
            
            $dp_count = $conn->query("SELECT COUNT(*) as total FROM orders WHERE bukti_dp IS NOT NULL AND status_order = 'confirmed'")->fetch_assoc();
            ?>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon pending">💰</div>
                    <div class="stat-info">
                        <h3>Bukti DP</h3>
                        <p><?= $dp_count['total'] ?></p>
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
                    <div class="stat-icon verified">✅</div>
                    <div class="stat-info">
                        <h3>Terverifikasi</h3>
                        <p><?= $stats['verified'] ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon total">💵</div>
                    <div class="stat-info">
                        <h3>Total Terverifikasi</h3>
                        <p><?= formatRupiah($stats['total_verified']) ?></p>
                    </div>
                </div>
            </div>

            <!-- DP Payments Table -->
            <div class="content-section" style="margin-top: 2rem;">
                <h2>💰 Bukti Down Payment (DP)</h2>
                
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Paket</th>
                                <th>Total Harga</th>
                                <th>DP (30%)</th>
                                <th>Tanggal Upload</th>
                                <th>Bukti DP</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($dp_orders->num_rows > 0): ?>
                                <?php while ($dp = $dp_orders->fetch_assoc()): ?>
                                <tr>
                                    <td><strong>#<?= $dp['order_id'] ?></strong></td>
                                    <td>
                                        <strong><?= htmlspecialchars($dp['customer_name']) ?></strong><br>
                                        <small style="color: #666;">📱 <?= $dp['no_telpon'] ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($dp['nama_paket']) ?></td>
                                    <td><strong><?= formatRupiah($dp['total_harga']) ?></strong></td>
                                    <td><strong style="color: #28a745;"><?= formatRupiah($dp['total_harga'] * 0.3) ?></strong></td>
                                    <td>
                                        <?= date('d M Y', strtotime($dp['created_at'])) ?><br>
                                        <small style="color: #666;"><?= date('H:i', strtotime($dp['created_at'])) ?></small>
                                    </td>
                                    <td>
                                        <a href="../uploads/payments/<?= htmlspecialchars($dp['bukti_dp']) ?>" 
                                           target="_blank" 
                                           class="btn-action btn-view">
                                            📄 Lihat DP
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <div class="empty-state-icon">📭</div>
                                        <h3>Belum ada bukti DP</h3>
                                        <p>Bukti DP dari customer akan muncul di sini</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payments Table -->
            <div class="content-section" style="margin-top: 2rem;">
                <h2>📋 Pembayaran Pelunasan</h2>
                
                <!-- Filter Buttons -->
                <div class="filter-section">
                    <button class="filter-btn active" onclick="filterTable('all')">Semua</button>
                    <button class="filter-btn" onclick="filterTable('pending')">Pending</button>
                    <button class="filter-btn" onclick="filterTable('verified')">Terverifikasi</button>
                    <button class="filter-btn" onclick="filterTable('rejected')">Ditolak</button>
                </div>
                
                <div class="table-wrapper">
                    <table id="paymentsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Order</th>
                                <th>Metode</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($payments->num_rows > 0): ?>
                                <?php while ($payment = $payments->fetch_assoc()): ?>
                                <tr data-status="<?= $payment['status_pembayaran'] ?>">
                                    <td><strong>#<?= $payment['id'] ?></strong></td>
                                    <td>
                                        <strong><?= htmlspecialchars($payment['customer_name']) ?></strong><br>
                                        <small style="color: #666;">📱 <?= $payment['no_telpon'] ?></small>
                                    </td>
                                    <td>
                                        <strong>#<?= $payment['order_id'] ?></strong><br>
                                        <small style="color: #666;"><?= htmlspecialchars($payment['nama_paket']) ?></small>
                                    </td>
                                    <td>
                                        <span style="text-transform: uppercase; font-weight: 500;">
                                            <?= htmlspecialchars($payment['metode_pembayaran']) ?>
                                        </span>
                                    </td>
                                    <td><strong style="color: #28a745;"><?= formatRupiah($payment['jumlah_bayar']) ?></strong></td>
                                    <td>
                                        <?= date('d M Y', strtotime($payment['tanggal_bayar'])) ?><br>
                                        <small style="color: #666;"><?= date('H:i', strtotime($payment['tanggal_bayar'])) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $payment['status_pembayaran'] ?>">
                                            <?php 
                                            $status_labels = [
                                                'pending' => '⏳ Pending',
                                                'verified' => '✅ Verified',
                                                'rejected' => '❌ Rejected'
                                            ];
                                            echo $status_labels[$payment['status_pembayaran']] ?? ucfirst($payment['status_pembayaran']);
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($payment['bukti_pembayaran']): ?>
                                            <a href="../uploads/payments/<?= htmlspecialchars($payment['bukti_pembayaran']) ?>" 
                                               target="_blank" 
                                               class="btn-action btn-view"
                                               title="Lihat Bukti Pembayaran">
                                                👁️ Bukti
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($payment['status_pembayaran'] === 'pending'): ?>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">
                                                <button type="submit" 
                                                        name="verify_payment" 
                                                        class="btn-action btn-verify"
                                                        onclick="return confirm('✅ Verifikasi pembayaran ini?\n\nCustomer: <?= htmlspecialchars($payment['customer_name']) ?>\nJumlah: <?= formatRupiah($payment['jumlah_bayar']) ?>')"
                                                        title="Verifikasi Pembayaran">
                                                    ✅ Verifikasi
                                                </button>
                                            </form>
                                            <button onclick="showRejectForm(<?= $payment['id'] ?>, '<?= htmlspecialchars($payment['customer_name']) ?>')" 
                                                    class="btn-action btn-delete"
                                                    title="Tolak Pembayaran">
                                                ❌ Tolak
                                            </button>
                                        <?php elseif ($payment['status_pembayaran'] === 'verified'): ?>
                                            <small style="color: #666;">
                                                Oleh: <?= htmlspecialchars($payment['verified_by_name'] ?? 'Admin') ?><br>
                                                <?= date('d M Y H:i', strtotime($payment['verified_at'])) ?>
                                            </small>
                                        <?php elseif ($payment['status_pembayaran'] === 'rejected' && $payment['keterangan']): ?>
                                            <small style="color: #dc3545;">
                                                <strong>Alasan:</strong><br>
                                                <?= htmlspecialchars($payment['keterangan']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">📭</div>
                                            <h3>Belum ada pembayaran</h3>
                                            <p>Pembayaran dari customer akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Payment Modal -->
    <div id="rejectModal" class="modal">
        <div class="modal-content">
            <h3>❌ Tolak Pembayaran</h3>
            <p id="customerInfo" style="color: #666; margin-bottom: 1rem;"></p>
            <form method="POST">
                <input type="hidden" name="payment_id" id="rejectPaymentId">
                <div class="form-group">
                    <label for="keterangan">Alasan Penolakan: <span style="color: red;">*</span></label>
                    <textarea name="keterangan" 
                              id="keterangan" 
                              required 
                              placeholder="Contoh: Format bukti transfer tidak sesuai, nominal tidak cocok, dll."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeRejectForm()" class="btn-action btn-view">Batal</button>
                    <button type="submit" name="reject_payment" class="btn-action btn-delete">Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectForm(paymentId, customerName) {
            document.getElementById('rejectPaymentId').value = paymentId;
            document.getElementById('customerInfo').textContent = 'Customer: ' + customerName;
            document.getElementById('rejectModal').style.display = 'flex';
            document.getElementById('keterangan').focus();
        }

        function closeRejectForm() {
            document.getElementById('rejectModal').style.display = 'none';
            document.getElementById('keterangan').value = '';
        }

        // Filter table by status
        function filterTable(status) {
            const rows = document.querySelectorAll('#paymentsTable tbody tr');
            const buttons = document.querySelectorAll('.filter-btn');
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter rows
            rows.forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Close modal on outside click
        window.onclick = function(event) {
            const modal = document.getElementById('rejectModal');
            if (event.target === modal) {
                closeRejectForm();
            }
        }

        // Close modal on ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeRejectForm();
            }
        });
    </script>
</body>
</html>
