<?php
/**
 * Konfigurasi WhatsApp API
 * 
 * PILIH SALAH SATU PROVIDER:
 * 1. Fonnte (https://fonnte.com) - Gratis trial 100 pesan
 * 2. Wablas (https://wablas.com) - Gratis trial
 * 3. Woowa (https://woowa.id) - Berbayar
 */

// Provider yang digunakan: 'fonnte', 'wablas', atau 'development'
define('WA_PROVIDER', 'fonnte'); // GUNAKAN FONNTE untuk kirim OTP sesungguhnya

// Nomor pengirim WhatsApp (format: 08978223198)
define('WA_SENDER', '08978223198');

// FONNTE API Configuration
define('FONNTE_API_URL', 'https://api.fonnte.com/send');
define('FONNTE_TOKEN', 'zM9K3vmF4uGHdSA1fb2y'); // Token dari Fonnte

// WABLAS API Configuration  
define('WABLAS_API_URL', 'https://solo.wablas.com/api/send-message');
define('WABLAS_TOKEN', 'YOUR_WABLAS_TOKEN_HERE'); // Dapatkan dari https://wablas.com

/**
 * CARA MENDAPATKAN TOKEN:
 * 
 * === FONNTE (RECOMMENDED) ===
 * 1. Daftar di https://fonnte.com
 * 2. Scan QR Code dengan WhatsApp nomor 08978223198
 * 3. Copy API Token dari dashboard
 * 4. Paste ke FONNTE_TOKEN di atas
 * 5. Ubah WA_PROVIDER menjadi 'fonnte'
 * 
 * === WABLAS ===
 * 1. Daftar di https://wablas.com
 * 2. Pilih paket (ada trial gratis)
 * 3. Connect WhatsApp nomor 08978223198
 * 4. Copy Domain & Token dari dashboard
 * 5. Paste ke WABLAS_TOKEN di atas
 * 6. Ubah WA_PROVIDER menjadi 'wablas'
 */
?>
