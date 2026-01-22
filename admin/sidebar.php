<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">💒 Perfect Wedding</div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">📊 Dashboard</a></li>
        <li><a href="orders.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['orders.php', 'order-detail.php']) ? 'active' : '' ?>">📦 Kelola Pesanan</a></li>
        <li><a href="customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>">👥 Kelola Customer</a></li>
        <li><a href="paket.php" class="<?= basename($_SERVER['PHP_SELF']) == 'paket.php' ? 'active' : '' ?>">💎 Kelola Paket</a></li>
        <li><a href="payments.php" class="<?= basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active' : '' ?>">💳 Verifikasi Pembayaran</a></li>
        <li><a href="gallery.php" class="<?= basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : '' ?>">🖼️ Kelola Gallery</a></li>
        <li><a href="chat.php" class="<?= basename($_SERVER['PHP_SELF']) == 'chat.php' ? 'active' : '' ?>">💬 Live Chat</a></li>
        <li><a href="settings.php" class="<?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '' ?>">⚙️ Pengaturan</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</aside>