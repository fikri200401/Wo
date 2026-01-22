<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();
$message = '';
$error = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'company_name' => sanitize($_POST['company_name']),
        'company_phone' => sanitize($_POST['company_phone']),
        'company_email' => sanitize($_POST['company_email']),
        'company_address' => sanitize($_POST['company_address']),
        'bank_account' => sanitize($_POST['bank_account']),
        'wa_api_token' => sanitize($_POST['wa_api_token'])
    ];
    
    foreach ($settings as $key => $value) {
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param("sss", $key, $value, $value);
        $stmt->execute();
        $stmt->close();
    }
    
    // Handle QRIS image upload
    if (isset($_FILES['qris_image']) && $_FILES['qris_image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['qris_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $qris_name = 'qris_' . time() . '.' . $ext;
            $upload_path = '../uploads/' . $qris_name;
            
            if (move_uploaded_file($_FILES['qris_image']['tmp_name'], $upload_path)) {
                $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('qris_image', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->bind_param("ss", $qris_name, $qris_name);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
    
    $message = 'Pengaturan berhasil disimpan!';
}

// Get current settings
$result = $conn->query("SELECT setting_key, setting_value FROM settings");
$settings = [];
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>⚙️ Pengaturan Sistem</h1>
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

            <form method="POST" enctype="multipart/form-data">
                <div class="card">
                    <h2>Informasi Perusahaan</h2>
                    
                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input type="text" name="company_name" 
                               value="<?= htmlspecialchars($settings['company_name'] ?? 'Perfect Wedding Organizer') ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label>Nomor Telepon / WhatsApp</label>
                        <input type="text" name="company_phone" 
                               value="<?= htmlspecialchars($settings['company_phone'] ?? '08978223198') ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="company_email" 
                               value="<?= htmlspecialchars($settings['company_email'] ?? 'info@perfectwedding.com') ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="company_address" rows="3" required><?= htmlspecialchars($settings['company_address'] ?? 'Jl. Pernikahan Bahagia No. 123, Jakarta') ?></textarea>
                    </div>
                </div>

                <div class="card">
                    <h2>Informasi Pembayaran</h2>
                    
                    <div class="form-group">
                        <label>Rekening Bank</label>
                        <textarea name="bank_account" rows="2" 
                                  placeholder="BCA 1234567890 a.n Perfect Wedding"><?= htmlspecialchars($settings['bank_account'] ?? '') ?></textarea>
                        <small style="color: #666;">Format: Nama Bank, Nomor Rekening, Atas Nama</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Upload QRIS Image</label>
                        <?php if (isset($settings['qris_image']) && $settings['qris_image']): ?>
                            <div style="margin-bottom: 1rem;">
                                <img src="../uploads/<?= htmlspecialchars($settings['qris_image']) ?>" 
                                     alt="QRIS" 
                                     style="max-width: 300px; border: 2px solid #ddd; border-radius: 10px;">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="qris_image" accept="image/*">
                        <small style="color: #666;">Upload gambar QRIS untuk pembayaran. Kosongkan jika tidak ingin mengubah.</small>
                    </div>
                </div>

                <div class="card">
                    <h2>Integrasi WhatsApp</h2>
                    
                    <div class="form-group">
                        <label>WhatsApp API Token</label>
                        <input type="text" name="wa_api_token" 
                               value="<?= htmlspecialchars($settings['wa_api_token'] ?? '') ?>" 
                               placeholder="Token API WhatsApp (opsional)">
                        <small style="color: #666;">Token untuk notifikasi WhatsApp otomatis. Kosongkan jika tidak menggunakan.</small>
                    </div>
                </div>

                <div class="card">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        💾 Simpan Pengaturan
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
