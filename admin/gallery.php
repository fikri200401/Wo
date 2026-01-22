<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();
$message = '';
$error = '';

// Handle upload new photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $judul = sanitize($_POST['judul']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $urutan = (int)$_POST['urutan'];
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadFile($_FILES['foto'], GALLERY_DIR);
        
        if ($upload_result['success']) {
            $foto = $upload_result['filename'];
            
            $stmt = $conn->prepare("
                INSERT INTO gallery (judul, deskripsi, foto, urutan, status)
                VALUES (?, ?, ?, ?, 'aktif')
            ");
            $stmt->bind_param("sssi", $judul, $deskripsi, $foto, $urutan);
            
            if ($stmt->execute()) {
                $message = 'Foto berhasil ditambahkan ke galeri!';
            } else {
                $error = 'Gagal menyimpan ke database!';
            }
            $stmt->close();
        } else {
            $error = $upload_result['message'];
        }
    } else {
        $error = 'Silakan pilih foto!';
    }
}

// Handle delete photo
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get filename first
    $stmt = $conn->prepare("SELECT foto FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $gallery = $result->fetch_assoc();
    $stmt->close();
    
    if ($gallery) {
        // Delete file
        deleteFile(GALLERY_DIR . $gallery['foto']);
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        
        $message = 'Foto berhasil dihapus!';
    }
}

// Get all gallery photos
$gallery_items = $conn->query("SELECT * FROM gallery ORDER BY urutan ASC, created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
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
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .card h2 {
            margin-bottom: 1.5rem;
            color: #667eea;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        input, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .gallery-info {
            padding: 1rem;
        }

        .gallery-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-logout {
            padding: 0.7rem 1.5rem;
            background: #dc3545;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>Kelola Galeri</h1>
                <div>
                    <span>👤 <?= $_SESSION['admin_name'] ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <div class="card">
                <h2>Upload Foto Baru</h2>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Urutan</label>
                        <input type="number" name="urutan" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" accept="image/*" required>
                    </div>
                    <button type="submit" name="upload" class="btn btn-primary">Upload Foto</button>
                </form>
            </div>

            <div class="card">
                <h2>Galeri Saat Ini</h2>
                <div class="gallery-grid">
                    <?php while ($item = $gallery_items->fetch_assoc()): ?>
                        <div class="gallery-item">
                            <img src="../uploads/gallery/<?= $item['foto'] ?>" 
                                 alt="<?= htmlspecialchars($item['judul']) ?>"
                                 onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                            <div class="gallery-info">
                                <h3><?= htmlspecialchars($item['judul']) ?></h3>
                                <p><?= htmlspecialchars($item['deskripsi']) ?></p>
                                <small>Urutan: <?= $item['urutan'] ?></small>
                                <div class="gallery-actions">
                                    <a href="?delete=<?= $item['id'] ?>" 
                                       onclick="return confirm('Hapus foto ini?')"
                                       class="btn btn-delete">Hapus</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
