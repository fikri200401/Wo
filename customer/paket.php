<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();

// Get all active packages
$paket_list = $conn->query("SELECT * FROM paket_wedding WHERE status = 'aktif' ORDER BY harga ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Wedding - Perfect Wedding Organizer</title>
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
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }

        .container {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .page-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title h1 {
            color: #667eea;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .paket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .paket-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            text-align: center;
        }

        .paket-card:hover {
            transform: translateY(-10px);
        }

        .paket-card.featured {
            border: 3px solid #667eea;
            position: relative;
        }

        .popular-badge {
            position: absolute;
            top: -15px;
            right: 20px;
            background: #667eea;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .paket-card h2 {
            color: #667eea;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .price {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            margin: 1.5rem 0;
        }

        .description {
            color: #666;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .features {
            list-style: none;
            text-align: left;
            margin: 2rem 0;
        }

        .features li {
            padding: 0.8rem 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .features li:before {
            content: "✓";
            color: #667eea;
            font-weight: bold;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        .btn-order {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.3s;
        }

        .btn-order:hover {
            transform: scale(1.05);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 2rem;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div>
                <h1 style="font-size: 1.5rem;">💒 Perfect Wedding</h1>
            </div>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="paket.php">Paket</a>
                <a href="profile.php">Profil</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <div class="page-title">
            <h1>Paket Wedding Kami</h1>
            <p style="color: #666; font-size: 1.1rem;">Pilih paket yang sesuai dengan impian Anda</p>
        </div>

        <div class="paket-grid">
            <?php 
            $index = 0;
            while ($paket = $paket_list->fetch_assoc()): 
                $featured = ($index === 1) ? 'featured' : '';
            ?>
                <div class="paket-card <?= $featured ?>">
                    <?php if ($featured): ?>
                        <div class="popular-badge">⭐ PALING POPULER</div>
                    <?php endif; ?>

                    <h2><?= htmlspecialchars($paket['nama_paket']) ?></h2>
                    <div class="price"><?= formatRupiah($paket['harga']) ?></div>
                    <p class="description"><?= htmlspecialchars($paket['deskripsi']) ?></p>

                    <ul class="features">
                        <?php 
                        $fasilitas = explode(',', $paket['fasilitas']);
                        foreach ($fasilitas as $item): 
                        ?>
                            <li><?= htmlspecialchars(trim($item)) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="order-new.php" class="btn-order">Pesan Paket Ini</a>
                </div>
            <?php 
                $index++;
            endwhile; 
            ?>
        </div>

        <div style="text-align: center; margin-top: 3rem; padding: 2rem; background: white; border-radius: 15px;">
            <h3 style="color: #667eea; margin-bottom: 1rem;">Butuh Paket Custom?</h3>
            <p style="color: #666; margin-bottom: 1.5rem;">
                Kami juga menyediakan paket wedding custom sesuai kebutuhan Anda.<br>
                Hubungi kami untuk konsultasi gratis!
            </p>
            <a href="order-new.php" class="btn-order" style="width: auto; padding: 1rem 3rem;">
                Konsultasi Sekarang
            </a>
        </div>
    </div>
</body>
</html>
