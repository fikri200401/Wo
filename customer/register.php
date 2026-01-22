<?php
// Load config untuk halaman normal
require_once '../config/config.php';

$message = '';
$error = '';

// Form Submit - Registrasi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $nama = sanitize($_POST['nama']);
    $no_telpon = sanitize($_POST['no_telpon']);
    $email = sanitize($_POST['email']);
    $alamat = sanitize($_POST['alamat']);
    
    // Cek apakah nomor sudah terdaftar
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id FROM customers WHERE no_telpon = ?");
    $stmt->bind_param("s", $no_telpon);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $error = 'Nomor telepon sudah terdaftar!';
    } else {
        // Registrasi langsung tanpa OTP
        $stmt = $conn->prepare("INSERT INTO customers (nama, no_telpon, email, alamat, is_verified) VALUES (?, ?, ?, ?, 1)");
        $stmt->bind_param("ssss", $nama, $no_telpon, $email, $alamat);
        
        if ($stmt->execute()) {
            $message = 'Registrasi berhasil! Silakan login.';
            
            // Redirect ke login setelah 2 detik
            header("refresh:2;url=login.php");
        } else {
            $error = 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.';
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perfect Wedding Organizer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .register-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
        }

        .logo {
            text-align: center;
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        h2 {
            text-align: center;
            color: #667eea;
            margin-bottom: 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            text-align: center;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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

        input, textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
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

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .links a {
            color: #667eea;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .otp-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .otp-input-group {
            display: flex;
            gap: 0.5rem;
            align-items: flex-end;
        }

        .otp-input-group input {
            flex: 1;
        }

        .btn-send-otp {
            padding: 0.8rem 1.5rem;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            transition: transform 0.3s;
        }

        .btn-send-otp:hover {
            transform: translateY(-2px);
            background: #218838;
        }

        .btn-send-otp:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .otp-info {
            background: #e7f3ff;
            padding: 0.8rem;
            border-radius: 8px;
            margin-top: 0.5rem;
            border-left: 4px solid #667eea;
            font-size: 0.9rem;
            display: none;
        }

        .otp-info.show {
            display: block;
        }

        small {
            display: block;
            margin-top: 0.3rem;
            color: #666;
            font-size: 0.85rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .register-container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            .logo {
                font-size: 2.5rem;
            }
            
            h2 {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }
            
            .register-container {
                padding: 1.5rem 1rem;
            }
            
            .logo {
                font-size: 2rem;
            }
            
            .otp-input-group {
                flex-direction: column;
            }
            
            .btn-send-otp {
                width: 100%;
                margin-top: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">💒</div>
        <h2>Daftar Akun Customer</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label for="no_telpon">Nomor Telepon (WhatsApp)</label>
                <input type="tel" id="no_telpon" name="no_telpon" placeholder="08xxxxxxxxxx" required 
                       pattern="[0-9]{10,13}">
                <small>Nomor ini akan digunakan untuk login</small>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" required></textarea>
            </div>

            <button type="submit" name="register" class="btn">Daftar</button>
        </form>

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin: 0 0.5rem;
        }

        .step.active {
            background: #667eea;
            color: white;
        }

        .otp-info {
            background: #e7f3ff;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }

        .otp-input {
            text-align: center;
            font-size: 1.5rem;
            letter-spacing: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">💒</div>
        <h2>Daftar Akun Customer</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <div class="step-indicator">
            <div class="step <?= $step === 1 ? 'active' : '' ?>">1</div>
            <div class="step <?= $step === 2 ? 'active' : '' ?>">2</div>
        </div>

        <?php if ($step === 1): ?>
        <!-- Form Registrasi -->
        <form method="POST">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label for="no_telpon">Nomor Telepon (WhatsApp)</label>
                <input type="tel" id="no_telpon" name="no_telpon" placeholder="08xxxxxxxxxx" required 
                       pattern="[0-9]{10,13}">
                <small style="color: #666;">Nomor ini akan digunakan untuk login dan menerima OTP</small>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" required></textarea>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" name="request_otp" class="btn">Kirim Kode OTP</button>
        </form>
        <?php endif; ?>

        <?php if ($step === 2): ?>
        <!-- Form Verifikasi OTP -->
        <div class="otp-info">
            <p><strong>📱 Kode OTP telah dikirim</strong></p>
            <p>Silakan cek WhatsApp Anda di nomor: <strong><?= $_SESSION['register_phone'] ?></strong></p>
            <p style="margin-top: 0.5rem; font-size: 0.9rem; color: #666;">
                Kode OTP berlaku selama 5 menit
            </p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label for="otp_code">Masukkan Kode OTP</label>
                <input type="text" id="otp_code" name="otp_code" class="otp-input" 
                       required pattern="[0-9]{6}" maxlength="6" placeholder="000000">
            </div>

            <button type="submit" name="verify_register" class="btn">Verifikasi & Daftar</button>
        </form>

<div class="links">
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            <p><a href="../index.php">← Kembali ke Beranda</a></p>
        </div>
    </div>

    <script>
        // Auto-format nomor telepon
        const phoneInput = document.getElementById('no_telpon');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    </script>
</body>
</html>
