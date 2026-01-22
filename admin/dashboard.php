<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();

// Get statistics
$total_customers = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'];
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$pending_payments = $conn->query("SELECT COUNT(*) as total FROM payments WHERE status_pembayaran = 'pending'")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(jumlah_bayar) as total FROM payments WHERE status_pembayaran = 'verified'")->fetch_assoc()['total'] ?? 0;

// Get new orders (today)
$new_orders_today = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['total'];

// Get new payments (today)
$new_payments_today = $conn->query("SELECT COUNT(*) as total FROM payments WHERE DATE(tanggal_bayar) = CURDATE()")->fetch_assoc()['total'];

// Get DP uploads (today)
$new_dp_today = $conn->query("SELECT COUNT(*) as total FROM orders WHERE bukti_dp IS NOT NULL AND DATE(updated_at) = CURDATE()")->fetch_assoc()['total'];

// Get recent orders
$recent_orders = $conn->query("
    SELECT o.*, c.nama as customer_name, p.nama_paket 
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding p ON o.paket_id = p.id
    ORDER BY o.created_at DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perfect Wedding Organizer</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-logout {
            padding: 0.7rem 1.5rem;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
        }

        .stat-card.customers .icon { color: #667eea; }
        .stat-card.orders .icon { color: #f093fb; }
        .stat-card.payments .icon { color: #ffd700; }
        .stat-card.revenue .icon { color: #4caf50; }

        /* Table */
        .content-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .content-section h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #666;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-confirmed { background: #d1ecf1; color: #0c5460; }
        .badge-paid { background: #d4edda; color: #155724; }
        .badge-completed { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }

        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-view { background: #667eea; color: white; }
        .btn-edit { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; color: white; }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: #667eea;
            color: white;
            border: none;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2rem;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1024px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                bottom: 0;
                width: 280px;
                transition: left 0.3s;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .header {
                padding: 4rem 1rem 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-icon {
                font-size: 2rem;
                width: 50px;
                height: 50px;
            }

            .stat-value {
                font-size: 1.8rem;
            }

            .dashboard-section {
                padding: 1.5rem;
            }

            .dashboard-section h2 {
                font-size: 1.3rem;
            }

            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            th, td {
                padding: 0.8rem;
                font-size: 0.9rem;
            }

            .btn-action {
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
                margin-bottom: 0.3rem;
                display: block;
                margin-right: 0;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 4rem 0.5rem 0.5rem;
            }

            .header h1 {
                font-size: 1.3rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .dashboard-section {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="menu-toggle" onclick="toggleSidebar()">☰ Menu</button>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>


        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <h1>Dashboard</h1>
                <div class="admin-info">
                    <span>👤 <?= $_SESSION['admin_name'] ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card customers">
                    <div class="icon">👥</div>
                    <h3>Total Customers</h3>
                    <div class="value"><?= $total_customers ?></div>
                </div>
                <div class="stat-card orders">
                    <div class="icon">📋</div>
                    <h3>Total Pesanan</h3>
                    <div class="value"><?= $total_orders ?></div>
                    <?php if ($new_orders_today > 0): ?>
                        <small style="color: #28a745; font-weight: bold;">🆕 <?= $new_orders_today ?> baru hari ini!</small>
                    <?php endif; ?>
                </div>
                <div class="stat-card payments">
                    <div class="icon">⏳</div>
                    <h3>Pending Pembayaran</h3>
                    <div class="value"><?= $pending_payments ?></div>
                    <?php if ($new_payments_today > 0): ?>
                        <small style="color: #28a745; font-weight: bold;">🆕 <?= $new_payments_today ?> baru hari ini!</small>
                    <?php endif; ?>
                </div>
                <div class="stat-card revenue">
                    <div class="icon">💰</div>
                    <h3>Bukti DP Hari Ini</h3>
                    <div class="value"><?= $new_dp_today ?></div>
                    <?php if ($new_dp_today > 0): ?>
                        <small style="color: #28a745; font-weight: bold;">🆕 Perlu dicek!</small>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="content-section">
                <h2>Pesanan Terbaru</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Paket</th>
                            <th>Tanggal Acara</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                            <td><?= htmlspecialchars($order['nama_paket']) ?></td>
                            <td><?= date('d M Y', strtotime($order['tanggal_acara'])) ?></td>
                            <td><?= formatRupiah($order['total_harga']) ?></td>
                            <td><span class="badge badge-<?= $order['status_order'] ?>"><?= ucfirst($order['status_order']) ?></span></td>
                            <td>
                                <a href="order-detail.php?id=<?= $order['id'] ?>" class="btn-action btn-view">Detail</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>
