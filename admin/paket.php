<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();
$message = '';
$error = '';

// Handle add new paket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_paket'])) {
    $nama_paket = sanitize($_POST['nama_paket']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $fasilitas = sanitize($_POST['fasilitas']);
    $status = sanitize($_POST['status']);
    
    // Handle foto upload
    $foto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $foto = 'paket_' . time() . '.' . $ext;
            $upload_path = '../uploads/paket/' . $foto;
            
            if (!is_dir('../uploads/paket/')) {
                mkdir('../uploads/paket/', 0777, true);
            }
            
            move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path);
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO paket_wedding (nama_paket, deskripsi, harga, fasilitas, foto, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsss", $nama_paket, $deskripsi, $harga, $fasilitas, $foto, $status);
    
    if ($stmt->execute()) {
        $message = 'Paket berhasil ditambahkan!';
    } else {
        $error = 'Gagal menambahkan paket.';
    }
    $stmt->close();
}

// Handle update paket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_paket'])) {
    $id = (int)$_POST['paket_id'];
    $nama_paket = sanitize($_POST['nama_paket']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $harga = (float)$_POST['harga'];
    $fasilitas = sanitize($_POST['fasilitas']);
    $status = sanitize($_POST['status']);
    
    // Handle foto upload
    $foto_update = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['foto']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $foto = 'paket_' . time() . '.' . $ext;
            $upload_path = '../uploads/paket/' . $foto;
            
            if (!is_dir('../uploads/paket/')) {
                mkdir('../uploads/paket/', 0777, true);
            }
            
            move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path);
            $foto_update = ", foto = '$foto'";
        }
    }
    
    $sql = "UPDATE paket_wedding SET nama_paket = ?, deskripsi = ?, harga = ?, fasilitas = ?, status = ? $foto_update WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdssi", $nama_paket, $deskripsi, $harga, $fasilitas, $status, $id);
    
    if ($stmt->execute()) {
        $message = 'Paket berhasil diupdate!';
    } else {
        $error = 'Gagal mengupdate paket.';
    }
    $stmt->close();
}

// Handle delete paket
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM paket_wedding WHERE id = $id");
    redirect('admin/paket.php');
}

// Get all paket
$paket_list = $conn->query("SELECT * FROM paket_wedding ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Wedding - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        .paket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .paket-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .paket-card:hover {
            transform: translateY(-5px);
        }

        .paket-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }

        .paket-content {
            padding: 1.5rem;
        }

        .paket-title {
            color: #667eea;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .paket-price {
            color: #28a745;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 1rem 0;
        }

        .paket-facilities {
            list-style: none;
            margin: 1rem 0;
        }

        .paket-facilities li {
            padding: 0.3rem 0;
            color: #666;
        }

        .paket-facilities li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
        }

        .paket-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }

        .modal-content {
            background: white;
            margin: 2rem auto;
            padding: 2rem;
            border-radius: 15px;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .close {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .close:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>💎 Kelola Paket Wedding</h1>
                <div class="admin-info">
                    <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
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
                <h2>
                    <span>Daftar Paket Wedding</span>
                    <button onclick="openAddModal()" class="btn btn-primary">➕ Tambah Paket Baru</button>
                </h2>

                <?php if ($paket_list->num_rows > 0): ?>
                    <div class="paket-grid">
                        <?php while ($paket = $paket_list->fetch_assoc()): ?>
                            <div class="paket-card">
                                <?php if ($paket['foto']): ?>
                                    <img src="../uploads/paket/<?= htmlspecialchars($paket['foto']) ?>" 
                                         alt="<?= htmlspecialchars($paket['nama_paket']) ?>" 
                                         class="paket-image">
                                <?php else: ?>
                                    <div class="paket-image" style="display: flex; align-items: center; justify-content: center; color: #999;">
                                        📦 No Image
                                    </div>
                                <?php endif; ?>
                                
                                <div class="paket-content">
                                    <h3 class="paket-title"><?= htmlspecialchars($paket['nama_paket']) ?></h3>
                                    <p style="color: #666;"><?= htmlspecialchars($paket['deskripsi']) ?></p>
                                    <div class="paket-price"><?= formatRupiah($paket['harga']) ?></div>
                                    
                                    <strong>Fasilitas:</strong>
                                    <ul class="paket-facilities">
                                        <?php 
                                        $fasilitas = explode(',', $paket['fasilitas']);
                                        foreach (array_slice($fasilitas, 0, 5) as $item): 
                                        ?>
                                            <li><?= htmlspecialchars(trim($item)) ?></li>
                                        <?php endforeach; ?>
                                        <?php if (count($fasilitas) > 5): ?>
                                            <li style="color: #999;">... dan lainnya</li>
                                        <?php endif; ?>
                                    </ul>
                                    
                                    <span class="badge badge-<?= $paket['status'] === 'aktif' ? 'verified' : 'cancelled' ?>">
                                        <?= $paket['status'] === 'aktif' ? '✓ Aktif' : '✗ Nonaktif' ?>
                                    </span>
                                    
                                    <div class="paket-actions">
                                        <button onclick='openEditModal(<?= json_encode($paket) ?>)' class="btn btn-warning">✏️ Edit</button>
                                        <a href="?delete=<?= $paket['id'] ?>" 
                                           onclick="return confirm('Yakin ingin menghapus paket ini?')" 
                                           class="btn btn-danger">🗑️ Hapus</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <h3>Belum ada paket</h3>
                        <p>Klik tombol "Tambah Paket Baru" untuk menambahkan paket wedding</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2>Tambah Paket Baru</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text" name="nama_paket" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" required min="0" step="1000">
                </div>
                
                <div class="form-group">
                    <label>Fasilitas (pisahkan dengan koma)</label>
                    <textarea name="fasilitas" rows="5" required 
                              placeholder="Dekorasi pelaminan,Sound system,Fotografer,Video shooting"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Foto Paket</label>
                    <input type="file" name="foto" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                
                <button type="submit" name="add_paket" class="btn btn-primary">Simpan Paket</button>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2>Edit Paket</h2>
            <form method="POST" enctype="multipart/form-data" id="editForm">
                <input type="hidden" name="paket_id" id="edit_id">
                
                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text" name="nama_paket" id="edit_nama" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" id="edit_harga" required min="0" step="1000">
                </div>
                
                <div class="form-group">
                    <label>Fasilitas (pisahkan dengan koma)</label>
                    <textarea name="fasilitas" id="edit_fasilitas" rows="5" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Foto Paket (kosongkan jika tidak ingin mengubah)</label>
                    <input type="file" name="foto" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="edit_status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                
                <button type="submit" name="update_paket" class="btn btn-primary">Update Paket</button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        function openEditModal(paket) {
            document.getElementById('edit_id').value = paket.id;
            document.getElementById('edit_nama').value = paket.nama_paket;
            document.getElementById('edit_deskripsi').value = paket.deskripsi;
            document.getElementById('edit_harga').value = paket.harga;
            document.getElementById('edit_fasilitas').value = paket.fasilitas;
            document.getElementById('edit_status').value = paket.status;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            if (event.target == addModal) {
                closeAddModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>
