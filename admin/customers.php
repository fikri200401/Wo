<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();

// Get all customers
$customers = $conn->query("
    SELECT c.*,
           COUNT(DISTINCT o.id) as total_orders,
           COALESCE(SUM(o.total_harga), 0) as total_spending
    FROM customers c
    LEFT JOIN orders o ON c.id = o.customer_id
    GROUP BY c.id
    ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Customer - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        .stats-badge {
            background: #e7f3ff;
            color: #0c5460;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.85rem;
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>Kelola Customer</h1>
                <div>
                    <span>👤 <?= $_SESSION['admin_name'] ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <div class="content-section">
                <h2 style="margin-bottom: 1.5rem;">Daftar Customer</h2>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Kontak</th>
                            <th>Alamat</th>
                            <th>Statistik</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($customer = $customers->fetch_assoc()): ?>
                        <tr>
                            <td><?= $customer['id'] ?></td>
                            <td><strong><?= htmlspecialchars($customer['nama']) ?></strong></td>
                            <td>
                                📱 <?= $customer['no_telpon'] ?><br>
                                📧 <?= htmlspecialchars($customer['email']) ?>
                            </td>
                            <td><?= htmlspecialchars(substr($customer['alamat'], 0, 50)) ?>...</td>
                            <td>
                                <span class="stats-badge">
                                    📋 <?= $customer['total_orders'] ?> Pesanan
                                </span>
                                <br>
                                <span class="stats-badge">
                                    💰 <?= formatRupiah($customer['total_spending']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($customer['is_verified']): ?>
                                    <span class="badge badge-verified">✓ Terverifikasi</span>
                                <?php else: ?>
                                    <span class="badge" style="background: #fff3cd; color: #856404;">
                                        Belum Verifikasi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
