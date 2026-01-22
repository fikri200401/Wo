<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/whatsapp_config.php';

/**
 * Kirim OTP via WhatsApp
 * Menggunakan nomor 08978223198 untuk mengirim kode OTP unik
 */
function sendWhatsAppOTP($phone_number, $otp_code) {
    // Format nomor telepon tujuan (hapus 0 di awal, tambah 62)
    $formatted_phone = $phone_number;
    if (substr($formatted_phone, 0, 1) === '0') {
        $formatted_phone = '62' . substr($formatted_phone, 1);
    }
    
    // Pesan OTP dengan instruksi jelas
    $message = "🔐 *Wedding Organizer - Kode OTP*\n\n";
    $message .= "Kode OTP Anda: *{$otp_code}*\n\n";
    $message .= "⚠️ PENTING:\n";
    $message .= "• Kode akan kadaluarsa dalam 5 menit\n";
    $message .= "• Bersifat SENSITIF dan RAHASIA\n";
    $message .= "• JANGAN berikan kepada siapapun\n";
    $message .= "• Gunakan untuk verifikasi registrasi\n\n";
    $message .= "Abaikan pesan ini jika Anda tidak merasa mendaftar.";
    
    // Simpan OTP ke database
    $conn = getConnection();
    $expires_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));
    
    $stmt = $conn->prepare("INSERT INTO otp_codes (no_telpon, otp_code, expires_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $phone_number, $otp_code, $expires_at);
    $stmt->execute();
    $stmt->close();
    
    // Pilih provider berdasarkan konfigurasi
    $send_success = false;
    $error_message = '';
    
    switch (WA_PROVIDER) {
        case 'fonnte':
            // FONNTE API - Kirim dari nomor 08978223198
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => FONNTE_API_URL,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => array(
                    'target' => $formatted_phone,
                    'message' => $message,
                    'countryCode' => '62',
                ),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: " . FONNTE_TOKEN
                ),
            ));
            
            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            $result = json_decode($response, true);
            $send_success = ($http_code == 200 && isset($result['status']) && $result['status'] == true);
            $error_message = isset($result['reason']) ? $result['reason'] : 'Unknown error';
            
            error_log("Fonnte Response: " . $response);
            break;
            
        case 'wablas':
            // WABLAS API - Kirim dari nomor 08978223198
            $curl = curl_init();
            $data = [
                'phone' => $formatted_phone,
                'message' => $message,
                'secret' => false,
                'retry' => false,
                'isGroup' => false,
            ];
            
            curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                "Authorization: " . WABLAS_TOKEN,
                "Content-Type: application/json"
            ));
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($curl, CURLOPT_URL, WABLAS_API_URL);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            
            $result = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            $response_data = json_decode($result, true);
            $send_success = ($http_code == 200 && isset($response_data['status']) && $response_data['status'] == true);
            $error_message = isset($response_data['message']) ? $response_data['message'] : 'Unknown error';
            
            error_log("Wablas Response: " . $result);
            break;
            
        case 'development':
        default:
            // MODE DEVELOPMENT: Log OTP ke error.log
            error_log("═══════════════════════════════════");
            error_log("KODE OTP DARI 08978223198");
            error_log("Tujuan: {$phone_number}");
            error_log("Kode OTP: {$otp_code}");
            error_log("Kadaluarsa: 5 menit");
            error_log("SENSITIF - Jangan dibagikan!");
            error_log("═══════════════════════════════════");
            
            $send_success = true;
            break;
    }
    
    if ($send_success) {
        return [
            'success' => true,
            'message' => 'Kode OTP telah dikirim dari 08978223198 ke WhatsApp ' . $phone_number
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Gagal mengirim OTP: ' . $error_message
        ];
    }
}

/**
 * Verifikasi OTP
 */
function verifyOTP($phone_number, $otp_code) {
    $conn = getConnection();
    
    // Debug: Cek waktu sekarang
    $current_time = date('Y-m-d H:i:s');
    error_log("=== VERIFIKASI OTP ===");
    error_log("Waktu sekarang: {$current_time}");
    error_log("Nomor: {$phone_number}");
    error_log("Kode input: {$otp_code}");
    
    // Debug: Cek OTP yang ada di database
    $debug_stmt = $conn->prepare("SELECT otp_code, expires_at, is_used, TIMESTAMPDIFF(SECOND, NOW(), expires_at) as sisa_detik FROM otp_codes WHERE no_telpon = ? ORDER BY created_at DESC LIMIT 1");
    $debug_stmt->bind_param("s", $phone_number);
    $debug_stmt->execute();
    $debug_result = $debug_stmt->get_result();
    if ($debug_result->num_rows > 0) {
        $debug_row = $debug_result->fetch_assoc();
        error_log("OTP di database:");
        error_log("  - Kode: {$debug_row['otp_code']}");
        error_log("  - Expires: {$debug_row['expires_at']}");
        error_log("  - Used: {$debug_row['is_used']}");
        error_log("  - Sisa waktu: {$debug_row['sisa_detik']} detik");
    } else {
        error_log("Tidak ada OTP di database untuk nomor: {$phone_number}");
    }
    $debug_stmt->close();
    
    $stmt = $conn->prepare("
        SELECT id, expires_at FROM otp_codes 
        WHERE no_telpon = ? 
        AND otp_code = ? 
        AND expires_at > NOW() 
        AND is_used = 0
        ORDER BY created_at DESC 
        LIMIT 1
    ");
    
    $stmt->bind_param("ss", $phone_number, $otp_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $otp_id = $row['id'];
        
        error_log("✓ OTP VALID! ID: {$otp_id}");
        
        // Tandai OTP sebagai sudah digunakan
        $update_stmt = $conn->prepare("UPDATE otp_codes SET is_used = 1 WHERE id = ?");
        $update_stmt->bind_param("i", $otp_id);
        $update_stmt->execute();
        $update_stmt->close();
        
        $stmt->close();
        return true;
    }
    
    error_log("✗ OTP TIDAK VALID!");
    $stmt->close();
    return false;
}

/**
 * Kirim notifikasi pesanan baru ke admin via WhatsApp
 */
function notifyAdminNewOrder($order_id, $customer_name) {
    $admin_phone = WA_NUMBER;
    $message = "🔔 *Pesanan Baru!*\n\n";
    $message .= "Order ID: #{$order_id}\n";
    $message .= "Customer: {$customer_name}\n";
    $message .= "Silakan cek dashboard admin untuk detail lengkap.";
    
    // Implementasi pengiriman sama seperti sendWhatsAppOTP
    error_log("Notifikasi admin: {$message}");
    
    return true;
}

/**
 * Kirim konfirmasi pembayaran ke customer
 */
function notifyCustomerPayment($phone_number, $status, $order_id) {
    $message = "";
    if ($status === 'verified') {
        $message = "✅ *Pembayaran Dikonfirmasi*\n\n";
        $message .= "Order ID: #{$order_id}\n";
        $message .= "Pembayaran Anda telah dikonfirmasi.\n";
        $message .= "Terima kasih telah mempercayai layanan kami!";
    } else {
        $message = "❌ *Pembayaran Ditolak*\n\n";
        $message .= "Order ID: #{$order_id}\n";
        $message .= "Maaf, pembayaran Anda ditolak.\n";
        $message .= "Silakan hubungi customer service kami.";
    }
    
    error_log("Notifikasi customer {$phone_number}: {$message}");
    
    return true;
}
?>
