<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];

// Get customer info
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get orders
$stmt = $conn->prepare("
    SELECT o.*, p.nama_paket, p.harga,
           pay.status_pembayaran,
           (SELECT COUNT(*) FROM chat_messages WHERE order_id = o.id AND sender_type = 'admin' AND is_read = 0) as unread_messages
    FROM orders o
    JOIN paket_wedding p ON o.paket_id = p.id
    LEFT JOIN payments pay ON o.id = pay.order_id
    WHERE o.customer_id = ?
    ORDER BY o.created_at DESC
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Perfect Wedding Organizer</title>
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

        /* Header */
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        /* Main Content */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .welcome-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .welcome-card h1 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .welcome-card p {
            color: #666;
        }

        /* Actions */
        .action-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: transform 0.3s;
            text-decoration: none;
            color: #333;
        }

        .action-card:hover {
            transform: translateY(-5px);
        }

        .action-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .action-card h3 {
            color: #667eea;
        }

        /* Orders Section */
        .orders-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .orders-section h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .order-card {
            border: 2px solid #eee;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .order-id {
            font-weight: bold;
            color: #667eea;
        }

        .order-body {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .order-info p {
            margin-bottom: 0.5rem;
            color: #666;
        }

        .order-info strong {
            color: #333;
        }

        .order-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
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

        .btn {
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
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

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }

        .empty-state .icon {
            font-size: 5rem;
            margin-bottom: 1rem;
        }

        .notification-badge {
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            header {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .logo {
                font-size: 1.2rem;
            }

            .user-menu {
                flex-direction: column;
                gap: 0.5rem;
            }

            nav {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            nav a {
                margin-left: 0;
            }

            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .welcome-card {
                padding: 1.5rem;
            }

            .welcome-card h1 {
                font-size: 1.5rem;
            }

            .action-cards {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .action-card {
                padding: 1.5rem;
            }

            .action-card .icon {
                font-size: 2.5rem;
            }

            .orders-section {
                padding: 1.5rem;
                overflow-x: auto;
            }

            .orders-table {
                min-width: 600px;
            }

            .orders-section h2 {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-card {
                padding: 1rem;
            }

            .welcome-card h1 {
                font-size: 1.3rem;
            }

            .action-card {
                padding: 1rem;
            }

            .orders-section {
                padding: 1rem;
            }

            .status-badge {
                font-size: 0.75rem;
                padding: 0.3rem 0.6rem;
            }
        }

        /* Tablet */
        @media (min-width: 769px) and (max-width: 1024px) {
            .action-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">💒 Perfect Wedding</div>
        <div class="user-menu">
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="paket.php">Paket Wedding</a>
                <a href="profile.php">Profil</a>
            </nav>
            <span>👤 <?= htmlspecialchars($customer['nama']) ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="welcome-card">
            <h1>Selamat Datang, <?= htmlspecialchars($customer['nama']) ?>!</h1>
            <p>Kelola pesanan wedding organizer Anda dengan mudah</p>
        </div>

        <div class="action-cards">
            <a href="paket.php" class="action-card">
                <div class="icon">📦</div>
                <h3>Lihat Paket</h3>
                <p>Pilih paket wedding</p>
            </a>
            <a href="order-new.php" class="action-card">
                <div class="icon">➕</div>
                <h3>Pesan Sekarang</h3>
                <p>Buat pesanan baru</p>
            </a>
            <a href="profile.php" class="action-card">
                <div class="icon">👤</div>
                <h3>Profil Saya</h3>
                <p>Kelola akun Anda</p>
            </a>
        </div>

        <div class="orders-section">
            <h2>Pesanan Saya</h2>
            
            <?php if ($orders->num_rows > 0): ?>
                <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <span class="order-id">Order #<?= $order['id'] ?></span>
                        <span class="badge badge-<?= $order['status_order'] ?>">
                            <?= ucfirst($order['status_order']) ?>
                        </span>
                    </div>
                    <div class="order-body">
                        <div class="order-info">
                            <p><strong>Paket:</strong> <?= htmlspecialchars($order['nama_paket']) ?></p>
                            <p><strong>Total:</strong> <?= formatRupiah($order['total_harga']) ?></p>
                        </div>
                        <div class="order-info">
                            <p><strong>Tanggal Acara:</strong> <?= date('d M Y', strtotime($order['tanggal_acara'])) ?></p>
                            <p><strong>Lokasi:</strong> <?= htmlspecialchars($order['lokasi_acara']) ?></p>
                        </div>
                        <div class="order-info">
                            <p><strong>Status Pembayaran:</strong> 
                                <?php if ($order['status_pembayaran']): ?>
                                    <span class="badge badge-<?= $order['status_pembayaran'] ?>">
                                        <?= ucfirst($order['status_pembayaran']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-pending">Belum Bayar</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <div class="order-actions">
                        <a href="order-detail.php?id=<?= $order['id'] ?>" class="btn btn-info">Lihat Detail</a>
                        
                        <?php if ($order['status_order'] === 'confirmed' && !$order['status_pembayaran']): ?>
                            <a href="payment.php?order_id=<?= $order['id'] ?>" class="btn btn-success">Bayar Sekarang</a>
                        <?php endif; ?>
                        
                        <?php if ($order['status_order'] !== 'cancelled'): ?>
                            <a href="chat.php?order_id=<?= $order['id'] ?>" class="btn btn-primary">
                                Chat Admin
                                <?php if ($order['unread_messages'] > 0): ?>
                                    <span class="notification-badge"><?= $order['unread_messages'] ?></span>
                                <?php endif; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">📦</div>
                    <h3>Belum Ada Pesanan</h3>
                    <p>Mulai pesan paket wedding untuk acara spesial Anda</p>
                    <a href="paket.php" class="btn btn-primary" style="margin-top: 1rem;">Lihat Paket Wedding</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
