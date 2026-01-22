<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$message = '';
$error = '';

// Get available packages
$paket_list = $conn->query("SELECT * FROM paket_wedding WHERE status = 'aktif' ORDER BY harga ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_SESSION['customer_id'];
    $paket_id = sanitize($_POST['paket_id']);
    $tanggal_acara = sanitize($_POST['tanggal_acara']);
    $lokasi_acara = sanitize($_POST['lokasi_acara']);
    $jumlah_tamu = (int)$_POST['jumlah_tamu'];
    $catatan = sanitize($_POST['catatan']);
    
    // Validate bukti DP upload - WAJIB
    if (!isset($_FILES['bukti_dp']) || $_FILES['bukti_dp']['error'] !== 0) {
        $error = 'Bukti transfer DP wajib dilampirkan!';
    } else {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['bukti_dp']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau PDF.';
        } elseif ($_FILES['bukti_dp']['size'] > 5000000) { // Max 5MB
            $error = 'Ukuran file terlalu besar. Maksimal 5MB.';
        } else {
            // Get paket price
            $stmt = $conn->prepare("SELECT harga FROM paket_wedding WHERE id = ?");
            $stmt->bind_param("i", $paket_id);
            $stmt->execute();
            $paket = $stmt->get_result()->fetch_assoc();
            $total_harga = $paket['harga'];
            $stmt->close();
            
            // Generate unique filename for bukti DP
            $bukti_dp_name = 'dp_' . time() . '_' . $customer_id . '.' . $ext;
            $upload_path = '../uploads/payments/' . $bukti_dp_name;
            
            // Create directory if not exists
            if (!is_dir('../uploads/payments/')) {
                mkdir('../uploads/payments/', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['bukti_dp']['tmp_name'], $upload_path)) {
                // Insert order with bukti DP
                $stmt = $conn->prepare("
                    INSERT INTO orders (customer_id, paket_id, tanggal_acara, lokasi_acara, jumlah_tamu, total_harga, catatan, bukti_dp, status_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                $stmt->bind_param("iissidss", $customer_id, $paket_id, $tanggal_acara, $lokasi_acara, $jumlah_tamu, $total_harga, $catatan, $bukti_dp_name);
                
                if ($stmt->execute()) {
                    $order_id = $stmt->insert_id;
                    $message = 'Pesanan berhasil dibuat dengan bukti DP! Menunggu verifikasi admin.';
                    
                    // Send notification to admin
                    require_once '../includes/whatsapp.php';
                    notifyAdminNewOrder($order_id, $_SESSION['customer_name']);
                    
                    // Redirect to order detail
                    header("refresh:2;url=order-detail.php?id=" . $order_id);
                } else {
                    $error = 'Gagal membuat pesanan. Silakan coba lagi.';
                }
                $stmt->close();
            } else {
                $error = 'Gagal mengupload bukti transfer. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Paket - Perfect Wedding Organizer</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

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

        .paket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .paket-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .paket-card:hover {
            transform: translateY(-5px);
        }

        .paket-card.selected {
            border-color: #667eea;
        }

        .paket-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .price {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin: 1rem 0;
        }

        .fasilitas {
            list-style: none;
            text-align: left;
            margin: 1.5rem 0;
        }

        .fasilitas li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .fasilitas li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
        }

        .order-form {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .order-form h2 {
            color: #667eea;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <h1>Pesan Paket Wedding</h1>
        <p>Pilih paket dan lengkapi data acara Anda</p>
    </header>

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <h2 style="margin: 2rem 0 1rem;">Pilih Paket Wedding</h2>
        <div class="paket-grid">
            <?php while ($paket = $paket_list->fetch_assoc()): ?>
            <div class="paket-card" onclick="selectPaket(<?= $paket['id'] ?>)">
                <h3><?= htmlspecialchars($paket['nama_paket']) ?></h3>
                <div class="price"><?= formatRupiah($paket['harga']) ?></div>
                <p><?= htmlspecialchars($paket['deskripsi']) ?></p>
                <ul class="fasilitas">
                    <?php 
                    $fasilitas = explode(',', $paket['fasilitas']);
                    foreach ($fasilitas as $item): 
                    ?>
                        <li><?= htmlspecialchars(trim($item)) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="order-form" id="orderForm" style="display: none;">
            <h2>Detail Pemesanan</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="paket_id" id="selectedPaketId">

                <div class="form-group">
                    <label for="tanggal_acara">Tanggal Acara</label>
                    <input type="date" id="tanggal_acara" name="tanggal_acara" required 
                           min="<?= date('Y-m-d', strtotime('+30 days')) ?>">
                    <small style="color: #666;">Minimal 30 hari dari hari ini</small>
                </div>

                <div class="form-group">
                    <label for="lokasi_acara">Lokasi Acara</label>
                    <textarea id="lokasi_acara" name="lokasi_acara" required 
                              placeholder="Contoh: Gedung Serbaguna, Jl. Merdeka No. 123, Jakarta"></textarea>
                </div>

                <div class="form-group">
                    <label for="jumlah_tamu">Perkiraan Jumlah Tamu</label>
                    <input type="number" id="jumlah_tamu" name="jumlah_tamu" required min="1">
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan Tambahan (Opsional)</label>
                    <textarea id="catatan" name="catatan" 
                              placeholder="Tambahkan permintaan khusus atau catatan untuk tim kami"></textarea>
                </div>

                <div class="form-group">
                    <label for="bukti_dp" style="color: #d9534f; font-weight: bold;">
                        📸 Upload Bukti Transfer DP (WAJIB) *
                    </label>
                    <input type="file" id="bukti_dp" name="bukti_dp" required 
                           accept=".jpg,.jpeg,.png,.pdf" onchange="previewImage(this)">
                    <small style="color: #666;">Format: JPG, PNG, atau PDF. Maksimal 5MB</small>
                    <div id="imagePreview" style="margin-top: 1rem; display: none;">
                        <img id="preview" src="" alt="Preview" style="max-width: 300px; border-radius: 10px; border: 2px solid #ddd;">
                    </div>
                </div>

                <div style="background: #fff3cd; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                    <strong>⚠️ PENTING:</strong><br>
                    - Pesanan hanya bisa diproses setelah bukti transfer DP dilampirkan<br>
                    - Pastikan bukti transfer jelas dan terbaca<br>
                    - DP minimal 30% dari total harga paket
                </div>

                <button type="submit" class="btn">📤 Kirim Pesanan dengan Bukti DP</button>
            </form>
        </div>
    </div>

    <script>
        function selectPaket(paketId) {
            // Remove previous selection
            document.querySelectorAll('.paket-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selection to clicked card
            event.currentTarget.classList.add('selected');
            
            // Set hidden input
            document.getElementById('selectedPaketId').value = paketId;
            
            // Show form
            document.getElementById('orderForm').style.display = 'block';
            
            // Scroll to form
            document.getElementById('orderForm').scrollIntoView({ behavior: 'smooth' });
        }

        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewDiv = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileName = file.name.toLowerCase();
                
                // Check if it's a PDF
                if (fileName.endsWith('.pdf')) {
                    previewDiv.style.display = 'block';
                    preview.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIj48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1zaXplPSIxOCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPvCfk4QgUERGIEZpbGU8L3RleHQ+PC9zdmc+';
                    preview.alt = 'PDF File: ' + file.name;
                } else {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        previewDiv.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            }
        }
    </script>
</body>
</html>
