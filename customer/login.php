<?php
require_once '../config/config.php';

$message = '';
$error = '';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    redirect('customer/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no_telpon = sanitize($_POST['no_telpon']);
    
    // Cek apakah nomor terdaftar
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, nama, email FROM customers WHERE no_telpon = ? AND is_verified = 1");
    $stmt->bind_param("s", $no_telpon);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Set session
        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['nama'];
        $_SESSION['customer_email'] = $user['email'];
        $_SESSION['customer_phone'] = $no_telpon;
        
        redirect('customer/dashboard.php');
    } else {
        $error = 'Nomor telepon tidak terdaftar!';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Customer - Perfect Wedding Organizer</title>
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

        .login-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 450px;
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

        input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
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

        .info-box {
            background: #e7f3ff;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #2196F3;
            font-size: 0.9rem;
        }

        .demo-box {
            background: #f0f9ff;
            padding: 1.2rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border: 2px dashed #667eea;
        }

        .demo-box h3 {
            color: #667eea;
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .demo-credentials {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 0.8rem;
        }

        .demo-credentials p {
            margin: 0.3rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .demo-credentials strong {
            color: #333;
        }

        .demo-credentials code {
            background: #f5f5f5;
            padding: 0.3rem 0.6rem;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            color: #667eea;
            font-weight: bold;
        }

        .btn-demo {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            margin-top: 0.5rem;
        }

        .btn-demo:hover {
            opacity: 0.9;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            .login-container {
                padding: 2rem 1.5rem;
                max-width: 100%;
            }

            .logo {
                font-size: 2.5rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .btn {
                padding: 0.9rem;
                font-size: 0.95rem;
            }

            .otp-input {
                font-size: 1.2rem;
                letter-spacing: 0.3rem;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 1.5rem 1rem;
            }

            .logo {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.3rem;
            }

            input {
                padding: 0.8rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">💒</div>
        <h2>Login Customer</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>

        <!-- Demo Account Box -->
        <div class="demo-box">
            <h3>🎭 Akun Demo</h3>
            <div class="demo-credentials">
                <p>
                    <strong>Nomor WA:</strong>
                    <code id="demoPhone">08123456789</code>
                </p>
            </div>
            <button type="button" onclick="loginDemo()" class="btn btn-demo">
                🚀 Login Sebagai Demo
            </button>
        </div>

        <div class="info-box">
            ℹ️ Masukkan nomor WhatsApp yang terdaftar untuk login.
        </div>

        <form method="POST" id="loginForm">
            <div class="form-group">
                <label for="no_telpon">Nomor Telepon (WhatsApp)</label>
                <input type="tel" id="no_telpon" name="no_telpon" placeholder="08xxxxxxxxxx" 
                       required pattern="[0-9]{10,13}" autofocus>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <div class="links">
            <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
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

        // Login demo function
        function loginDemo() {
            const demoPhone = document.getElementById('demoPhone').textContent;
            document.getElementById('no_telpon').value = demoPhone;
            document.getElementById('loginForm').submit();
