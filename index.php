<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfect Wedding Organizer - Wujudkan Pernikahan Impian Anda</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header & Navigation */
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        .btn-pesan {
            background: white;
            color: #667eea;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.3s;
        }

        .btn-pesan:hover {
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            margin-top: 60px;
            position: relative;
            height: 600px;
            background: url('uploads/hero-wedding.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
            max-width: 800px;
            padding: 2rem;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            animation: fadeInUp 1.2s ease;
        }

        .hero-btn {
            background: white;
            color: #667eea;
            padding: 1rem 3rem;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            animation: fadeInUp 1.4s ease;
        }

        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero {
                height: 500px;
            }
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero p {
                font-size: 1.1rem;
            }
        }

        /* About Section */
        .about {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
            text-align: center;
        }

        .about h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .about p {
            font-size: 1.1rem;
            color: #666;
            max-width: 800px;
            margin: 0 auto 3rem;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 1rem;
            color: #667eea;
        }

        /* Gallery Section */
        .gallery {
            background: #f8f9fa;
            padding: 4rem 2rem;
        }

        .gallery h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #667eea;
        }

        .gallery-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 300px;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
            padding: 2rem;
            transform: translateY(100%);
            transition: transform 0.3s;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        /* Price List Section */
        .price-section {
            max-width: 1200px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .price-section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #667eea;
        }

        .price-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .price-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .price-card:hover {
            transform: translateY(-10px);
        }

        .price-card.featured {
            border: 3px solid #667eea;
            transform: scale(1.05);
        }

        .price-card h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .price {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
            margin: 1rem 0;
        }

        .price-features {
            list-style: none;
            margin: 2rem 0;
            text-align: left;
        }

        .price-features li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .price-features li:before {
            content: "✓ ";
            color: #667eea;
            font-weight: bold;
        }

        .btn-order {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
            transition: transform 0.3s;
        }

        .btn-order:hover {
            transform: scale(1.05);
        }

        /* Contact Section */
        .contact {
            background: #667eea;
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .contact h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .contact-icon {
            font-size: 2rem;
        }

        /* Footer */
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 0.5rem 1rem;
                gap: 1rem;
            }

            .logo {
                font-size: 1.2rem;
            }

            .nav-links {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }

            .btn-pesan {
                padding: 0.4rem 1rem;
                font-size: 0.9rem;
            }

            .hero {
                padding: 60px 1rem;
                margin-top: 120px;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-btn {
                padding: 0.8rem 2rem;
                font-size: 0.9rem;
            }

            .about, .gallery, .price-section, .contact {
                padding: 3rem 1rem;
            }

            .about h2, .gallery h2, .price-section h2, .contact h2 {
                font-size: 1.8rem;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .feature-card {
                padding: 1.5rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .price-cards {
                flex-direction: column;
                align-items: center;
                gap: 2rem;
            }

            .price-card {
                max-width: 100%;
                width: 100%;
            }

            .contact-info {
                flex-direction: column;
                gap: 1.5rem;
            }

            .contact-item {
                text-align: center;
            }
        }

        /* Tablet (min-width: 769px and max-width: 1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            nav {
                padding: 0 1.5rem;
            }

            .nav-links {
                gap: 1.5rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .price-cards {
                flex-wrap: wrap;
                justify-content: center;
            }

            .price-card {
                max-width: 45%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <div class="logo">💒 Perfect Wedding</div>
            <ul class="nav-links">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#gallery">Galeri</a></li>
                <li><a href="#price">Paket</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
            <a href="customer/login.php" class="btn-pesan">Pesan Sekarang</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Wujudkan Pernikahan Impian Anda</h1>
            <p>Wedding organizer terpercaya untuk menciptakan momen spesial yang tak terlupakan</p>
            <a href="#price" class="hero-btn">Lihat Paket Wedding</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <h2>Tentang Kami</h2>
        <p>Perfect Wedding Organizer adalah partner terpercaya untuk mewujudkan pernikahan impian Anda. 
        Dengan pengalaman lebih dari 10 tahun, kami telah membantu ratusan pasangan menciptakan momen 
        pernikahan yang sempurna dan tak terlupakan.</p>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">👰</div>
                <h3>Profesional</h3>
                <p>Tim berpengalaman dan profesional dalam mengorganisir pernikahan</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💎</div>
                <h3>Berkualitas</h3>
                <p>Layanan berkualitas tinggi dengan vendor terpilih</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💰</div>
                <h3>Terjangkau</h3>
                <p>Paket wedding dengan harga yang kompetitif dan transparan</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⭐</div>
                <h3>Terpercaya</h3>
                <p>Ratusan klien puas dengan layanan kami</p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <h2>Galeri Karya Kami</h2>
        <div class="gallery-grid">
            <?php
            require_once 'config/config.php';
            $conn = getConnection();
            $query = "SELECT * FROM gallery WHERE status = 'aktif' ORDER BY urutan ASC";
            $result = $conn->query($query);
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $foto_path = 'uploads/gallery/' . $row['foto'];
                    if (!file_exists($foto_path)) {
                        $foto_path = 'https://via.placeholder.com/400x300?text=' . urlencode($row['judul']);
                    }
                    echo '<div class="gallery-item">';
                    echo '<img src="' . $foto_path . '" alt="' . htmlspecialchars($row['judul']) . '">';
                    echo '<div class="gallery-overlay">';
                    echo '<h3>' . htmlspecialchars($row['judul']) . '</h3>';
                    echo '<p>' . htmlspecialchars($row['deskripsi']) . '</p>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                for ($i = 1; $i <= 6; $i++) {
                    echo '<div class="gallery-item">';
                    echo '<img src="https://via.placeholder.com/400x300?text=Wedding+' . $i . '" alt="Wedding ' . $i . '">';
                    echo '<div class="gallery-overlay">';
                    echo '<h3>Wedding Elegant ' . $i . '</h3>';
                    echo '<p>Dekorasi pernikahan elegan dan mewah</p>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </section>

    <!-- Price List Section -->
    <section class="price-section" id="price">
        <h2>Paket Wedding Kami</h2>
        <div class="price-cards">
            <?php
            $query = "SELECT * FROM paket_wedding WHERE status = 'aktif' ORDER BY harga ASC";
            $result = $conn->query($query);
            
            if ($result->num_rows > 0) {
                $index = 0;
                while ($row = $result->fetch_assoc()) {
                    $featured = ($index === 1) ? 'featured' : '';
                    echo '<div class="price-card ' . $featured . '">';
                    echo '<h3>' . htmlspecialchars($row['nama_paket']) . '</h3>';
                    echo '<div class="price">' . formatRupiah($row['harga']) . '</div>';
                    echo '<p>' . htmlspecialchars($row['deskripsi']) . '</p>';
                    
                    $fasilitas = explode(',', $row['fasilitas']);
                    echo '<ul class="price-features">';
                    foreach ($fasilitas as $item) {
                        echo '<li>' . htmlspecialchars(trim($item)) . '</li>';
                    }
                    echo '</ul>';
                    
                    echo '<a href="customer/login.php" class="btn-order">Pesan Paket Ini</a>';
                    echo '</div>';
                    $index++;
                }
            }
            ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <h2>Hubungi Kami</h2>
        <p>Siap mewujudkan pernikahan impian Anda? Hubungi kami sekarang!</p>
        <div class="contact-info">
            <div class="contact-item">
                <span class="contact-icon">📱</span>
                <div>
                    <strong>WhatsApp</strong><br>
                    08978223198
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📧</span>
                <div>
                    <strong>Email</strong><br>
                    info@perfectwedding.com
                </div>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📍</span>
                <div>
                    <strong>Alamat</strong><br>
                    Jl. Pernikahan Bahagia No. 123, Jakarta
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Perfect Wedding Organizer. All rights reserved.</p>
        <p>Made with ❤️ for your special day</p>
    </footer>
</body>
</html>
            <span class="chat-icon">💬</span>
            <span class="chat-text">Chat dengan Kami</span>
            <span class="chat-badge" id="chatBadge">1</span>
        </div>

        <div id="chatBox" style="display: none;">
            <!-- Form Input Data Customer -->
            <div id="customerForm" class="chat-form">
                <div class="chat-header">
                    <div class="chat-header-info">
                        <img src="https://ui-avatars.com/api/?name=Perfect+Wedding&background=667eea&color=fff" alt="Admin" class="chat-avatar">
                        <div>
                            <h4>Perfect Wedding</h4>
                            <span class="chat-status">
                                <span class="status-dot"></span> Online
                            </span>
                        </div>
                    </div>
                    <button onclick="toggleChat()" class="chat-close">×</button>
                </div>

                <div class="form-body">
                    <div class="form-welcome">
                        <div class="welcome-icon">👋</div>
                        <h3>Halo! Selamat Datang</h3>
                        <p>Silakan isi data Anda untuk memulai konsultasi</p>
                    </div>

                    <form id="contactForm" onsubmit="submitContactForm(event)">
                        <div class="form-group">
                            <label for="customerName">
                                <span class="label-icon">👤</span> Nama Lengkap
                            </label>
                            <input type="text" 
                                   id="customerName" 
                                   name="name" 
                                   placeholder="Masukkan nama Anda" 
                                   required
                                   autocomplete="name">
                        </div>

                        <div class="form-group">
                            <label for="customerPhone">
                                <span class="label-icon">📱</span> Nomor WhatsApp
                            </label>
                            <input type="tel" 
                                   id="customerPhone" 
                                   name="phone" 
                                   placeholder="08xxxxxxxxxx" 
                                   pattern="[0-9]{10,13}"
                                   required
                                   autocomplete="tel">
                            <small style="color: #666; font-size: 0.85rem; margin-top: 0.3rem; display: block;">
                                Contoh: 08123456789
                            </small>
                        </div>

                        <button type="submit" class="btn-submit">
                            💬 Mulai Chat
                        </button>
                    </form>
                </div>
            </div>

            <!-- Chat Interface (Hidden initially) -->
            <div id="chatInterface" style="display: none;">
                <div class="chat-header">
                    <div class="chat-header-info">
                        <img src="https://ui-avatars.com/api/?name=Perfect+Wedding&background=667eea&color=fff" alt="Admin" class="chat-avatar">
                        <div>
                            <h4>Perfect Wedding</h4>
                            <span class="chat-status">
                                <span class="status-dot"></span> Online
                            </span>
                        </div>
                    </div>
                    <button onclick="toggleChat()" class="chat-close">×</button>
                </div>

                <div class="chat-body" id="chatBody">
                    <div class="chat-message admin-message">
                        <div class="message-avatar">👋</div>
                        <div class="message-content">
                            <p>Halo <strong id="displayName"></strong>! Selamat datang di Perfect Wedding Organizer!</p>
                            <span class="message-time">Baru saja</span>
                        </div>
                    </div>
                    <div class="chat-message admin-message">
                        <div class="message-avatar">💒</div>
                        <div class="message-content">
                            <p>Ada yang bisa kami bantu untuk pernikahan impian Anda?</p>
                            <span class="message-time">Baru saja</span>
                        </div>
                    </div>

                    <!-- Quick Replies -->
                    <div class="quick-replies">
                        <button onclick="sendQuickReply('Saya ingin konsultasi paket wedding')">🎁 Info Paket</button>
                        <button onclick="sendQuickReply('Berapa harga paket wedding?')">💰 Harga</button>
                        <button onclick="sendQuickReply('Saya ingin lihat portfolio')">📸 Portfolio</button>
                    </div>
                </div>

                <div class="chat-input-area">
                    <form onsubmit="sendMessage(event)" class="message-form">
                        <textarea id="messageInput" 
                                  placeholder="Ketik pesan Anda..." 
                                  rows="1"
                                  onkeypress="handleKeyPress(event)"></textarea>
                        <button type="submit" class="btn-send-msg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M2,21L23,12L2,3V10L17,12L2,14V21Z"/>
                            </svg>
                        </button>
                    </form>
                    <button onclick="contactWhatsApp()" class="btn-whatsapp-small">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2M12.05 3.67C14.25 3.67 16.31 4.53 17.87 6.09C19.42 7.65 20.28 9.72 20.28 11.92C20.28 16.46 16.58 20.15 12.04 20.15C10.56 20.15 9.11 19.76 7.85 19L7.55 18.83L4.43 19.65L5.26 16.61L5.06 16.29C4.24 15 3.8 13.47 3.8 11.91C3.81 7.37 7.5 3.67 12.05 3.67M8.53 7.33C8.37 7.33 8.1 7.39 7.87 7.64C7.65 7.89 7 8.5 7 9.71C7 10.93 7.89 12.1 8 12.27C8.14 12.44 9.76 14.94 12.25 16C12.84 16.27 13.3 16.42 13.66 16.53C14.25 16.72 14.79 16.69 15.22 16.63C15.7 16.56 16.68 16.03 16.89 15.45C17.1 14.87 17.1 14.38 17.04 14.27C16.97 14.17 16.81 14.11 16.56 14C16.31 13.86 15.09 13.26 14.87 13.18C14.64 13.1 14.5 13.06 14.31 13.3C14.15 13.55 13.67 14.11 13.53 14.27C13.38 14.44 13.24 14.46 13 14.34C12.74 14.21 11.94 13.95 11 13.11C10.26 12.45 9.77 11.64 9.62 11.39C9.5 11.15 9.61 11 9.73 10.89C9.84 10.78 10 10.6 10.1 10.45C10.23 10.31 10.27 10.2 10.35 10.04C10.43 9.87 10.39 9.73 10.33 9.61C10.27 9.5 9.77 8.26 9.56 7.77C9.36 7.29 9.16 7.35 9 7.34C8.86 7.34 8.7 7.33 8.53 7.33Z"/>
                        </svg>
                        WhatsApp
                    </button>
                </div>
            </div>
        /* General Styles */
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        #chatButton {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            position: relative;
        }

        #chatButton:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 30px rgba(102, 126, 234, 0.6);
        }

        .chat-icon {
            font-size: 24px;
            animation: bounce 2s infinite;
        }

        .chat-text {
            font-weight: 600;
            font-size: 14px;
        }

        .chat-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            border: 2px solid white;
            animation: pulse 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        #chatBox {
            position: absolute;
            bottom: 80px;
            right: 0;
            width: 380px;
            max-width: calc(100vw - 40px);
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: visible;
            animation: slideUp 0.3s ease;
            z-index: 10000;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chat-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: 2px solid white;
        }

        .chat-header h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .chat-status {
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
            opacity: 0.9;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #2ecc71;
            border-radius: 50%;
            animation: blink 2s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .chat-close {
            background: transparent;
            border: none;
            color: white;
            font-size: 30px;
            cursor: pointer;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
            padding: 0;
            line-height: 1;
        }

        .chat-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .chat-body {
            padding: 20px;
            max-height: 400px;
            overflow-y: auto;
            background: #f8f9fa;
        }

        #chatInterface {
            overflow: hidden;
            border-radius: 20px;
        }

        .chat-message {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message-avatar {
            font-size: 24px;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .message-content {
            background: white;
            padding: 12px 15px;
            border-radius: 15px;
            border-top-left-radius: 5px;
            max-width: 75%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .message-content p {
            margin: 0;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
            display: block;
        }

        .quick-replies {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 15px;
        }

        .quick-replies button {
            background: white;
            border: 2px solid #667eea;
            color: #667eea;
            padding: 12px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s;
            text-align: left;
            pointer-events: auto;
        }

        .quick-replies button:hover {
            background: #667eea;
            color: white;
            transform: translateX(5px);
        }

        .chat-footer {
            padding: 15px;
            background: white;
            border-top: 1px solid #eee;
        }

        .btn-whatsapp {
            width: 100%;
            background: #25D366;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-whatsapp:hover {
            background: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
        }

        /* Scrollbar */
        .chat-body::-webkit-scrollbar {
            width: 6px;
        }

        .chat-body::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        /* Form Styles */
        .chat-form {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            border-radius: 20px;
        }

        .form-body {
            padding: 2rem;
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            flex: 1;
            overflow-y: auto;
        }

        .form-welcome {
            text-align: center;
            margin-bottom: 2rem;
        }

        .welcome-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: wave 1.5s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(15deg); }
            75% { transform: rotate(-15deg); }
        }

        .form-welcome h3 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .form-welcome p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .label-icon {
            margin-right: 0.3rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: all 0.3s;
            background: white;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group input::placeholder {
            color: #999;
        }

        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Chat Input Area */
        .chat-input-area {
            padding: 1rem 1.5rem;
            background: white;
            border-top: 2px solid #f0f0f0;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .message-form {
            display: flex;
            gap: 0.8rem;
            align-items: flex-end;
            margin-bottom: 0.8rem;
        }

        .message-form textarea {
            flex: 1;
            padding: 0.8rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 20px;
            resize: none;
            font-family: inherit;
            font-size: 0.9rem;
            max-height: 100px;
            transition: all 0.3s;
            background: white;
        }

        .message-form textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-send-msg {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            flex-shrink: 0;
            padding: 0;
        }

        .btn-send-msg:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-send-msg:active {
            transform: scale(0.95);
        }

        .btn-whatsapp-small {
            width: 100%;
            background: #25D366;
            color: white;
            border: none;
            padding: 0.7rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .btn-whatsapp-small:hover {
            background: #128C7E;
            transform: translateY(-2px);
        }

        /* User message style */
        .chat-message.user {
            justify-content: flex-end;
        }

        .chat-message.user .message-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-top-right-radius: 5px;
            border-top-left-radius: 15px;
            margin-left: auto;
        }

        .chat-message.user .message-time {
            color: rgba(255,255,255,0.8);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            #chatBox {
                width: calc(100vw - 40px);
                bottom: 70px;
            }

            .chat-text {
                display: none;
            }

            #chatButton {
                width: 60px;
                height: 60px;
                padding: 0;
                justify-content: center;
                border-radius: 50%;
            }

            .form-body {
                padding: 1.5rem;
            }

            .welcome-icon {
                font-size: 3rem;
            }

            .message-form textarea {
                font-size: 0.85rem;
            }
        }
    </style>

    <script>
        // Customer data storage
        let customerData = {
            name: '',
            phone: '',
            session_id: ''
        };

        let chatRefreshInterval = null;

        // Check if customer data exists in localStorage
        function checkCustomerData() {
            const savedData = localStorage.getItem('customerData');
            if (savedData) {
                customerData = JSON.parse(savedData);
                return true;
            }
            return false;
        }

        function toggleChat() {
            console.log('Toggle chat clicked');
            const chatBox = document.getElementById('chatBox');
            const chatBadge = document.getElementById('chatBadge');
            const customerForm = document.getElementById('customerForm');
            const chatInterface = document.getElementById('chatInterface');
            
            if (chatBox.style.display === 'none') {
                console.log('Opening chat box');
                chatBox.style.display = 'block';
                chatBadge.style.display = 'none';
                
                // Check if customer has already filled the form
                if (checkCustomerData()) {
                    console.log('Customer data found:', customerData);
                    // Show chat interface
                    customerForm.style.display = 'none';
                    chatInterface.style.display = 'block';
                    document.getElementById('displayName').textContent = customerData.name;
                    loadChatMessages();
                    startChatRefresh();
                } else {
                    console.log('No customer data, showing form');
                    // Show form
                    customerForm.style.display = 'block';
                    chatInterface.style.display = 'none';
                }
            } else {
                console.log('Closing chat box');
                chatBox.style.display = 'none';
                stopChatRefresh();
            }
        }

        function submitContactForm(event) {
            event.preventDefault();
            
            const name = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('customerPhone').value.trim();
            
            // Validate phone number
            if (!/^[0-9]{10,13}$/.test(phone)) {
                alert('Nomor WhatsApp tidak valid. Masukkan 10-13 digit angka.');
                return false;
            }
            
            // Generate session ID
            const session_id = 'guest_' + phone + '_' + Date.now();
            
            // Save customer data
            customerData = { name, phone, session_id };
            localStorage.setItem('customerData', JSON.stringify(customerData));
            
            // Show chat interface
            document.getElementById('customerForm').style.display = 'none';
            document.getElementById('chatInterface').style.display = 'block';
            document.getElementById('displayName').textContent = name;
            
            // Load chat messages
            loadChatMessages();
            startChatRefresh();
            
            // Scroll chat to bottom
            setTimeout(() => {
                const chatBody = document.getElementById('chatBody');
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 100);
            
            return false;
        }

        function sendMessage(event) {
            event.preventDefault();
            event.stopPropagation();
            
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            
            if (!message) return false;
            
            // Add message to UI immediately
            addMessageToUI(message, 'user');
            
            // Clear input
            messageInput.value = '';
            messageInput.style.height = 'auto';
            messageInput.focus();
            
            // Send to server
            fetch('chat_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'send',
                    session_id: customerData.session_id,
                    name: customerData.name,
                    phone: customerData.phone,
                    message: message
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Message sent successfully');
                } else {
                    console.error('Failed to send message:', data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
            
            return false;
        }

        function addMessageToUI(message, type = 'user') {
            const chatBody = document.getElementById('chatBody');
            const quickReplies = chatBody.querySelector('.quick-replies');
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${type}-message`;
            
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            if (type === 'user') {
                messageDiv.innerHTML = `
                    <div class="message-content" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-left: auto; border-top-left-radius: 15px; border-top-right-radius: 5px;">
                        <p>${escapeHtml(message)}</p>
                        <span class="message-time" style="color: rgba(255,255,255,0.8);">${timeStr}</span>
                    </div>
                `;
            } else {
                messageDiv.innerHTML = `
                    <div class="message-avatar">👨‍💼</div>
                    <div class="message-content">
                        <p>${escapeHtml(message)}</p>
                        <span class="message-time">${timeStr}</span>
                    </div>
                `;
            }
            
            chatBody.insertBefore(messageDiv, quickReplies);
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        function loadChatMessages() {
            if (!customerData.session_id) return;
            
            fetch(`chat_api.php?action=get&session_id=${customerData.session_id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.messages) {
                        const chatBody = document.getElementById('chatBody');
                        const quickReplies = chatBody.querySelector('.quick-replies');
                        
                        // Remove old messages (except welcome messages)
                        const oldMessages = chatBody.querySelectorAll('.chat-message:not(.admin-message)');
                        oldMessages.forEach(msg => msg.remove());
                        
                        // Add new messages
                        data.messages.forEach(msg => {
                            const messageDiv = document.createElement('div');
                            messageDiv.className = `chat-message ${msg.sender_type}-message`;
                            
                            if (msg.sender_type === 'customer') {
                                messageDiv.innerHTML = `
                                    <div class="message-content" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-left: auto; border-top-left-radius: 15px; border-top-right-radius: 5px;">
                                        <p>${escapeHtml(msg.message)}</p>
                                        <span class="message-time" style="color: rgba(255,255,255,0.8);">${formatTime(msg.created_at)}</span>
                                    </div>
                                `;
                            } else {
                                messageDiv.innerHTML = `
                                    <div class="message-avatar">👨‍💼</div>
                                    <div class="message-content">
                                        <p>${escapeHtml(msg.message)}</p>
                                        <span class="message-time">${formatTime(msg.created_at)}</span>
                                    </div>
                                `;
                            }
                            
                            chatBody.insertBefore(messageDiv, quickReplies);
                        });
                        
                        chatBody.scrollTop = chatBody.scrollHeight;
                    }
                })
                .catch(error => {
                    console.error('Error loading messages:', error);
                });
        }

        function startChatRefresh() {
            if (chatRefreshInterval) return;
            chatRefreshInterval = setInterval(() => {
                loadChatMessages();
            }, 3000); // Refresh every 3 seconds
        }

        function stopChatRefresh() {
            if (chatRefreshInterval) {
                clearInterval(chatRefreshInterval);
                chatRefreshInterval = null;
            }
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage(event);
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }
                    chatInterface.style.display = 'block';
                    document.getElementById('displayName').textContent = customerData.name;
                    
                    // Load existing messages
                    loadChatMessages();
                    startChatRefresh();
             else {
                    // Show form
                    customerForm.style.display = 'block';
                    chatInterface.style.display = 'none';
                }
            else {
                chatBox.style.display = 'none';
            }
        

        function submitContactForm(event) {
            event.preventDefault();
            console.log('Form submitted');
            
            const name = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('customerPhone').value.trim();
            
            console.log('Name:', name, 'Phone:', phone);
            
            // Validate phone number
            if (!/^[0-9]{10,13}$/.test(phone)) {
                alert('Nomor WhatsApp tidak valid. Masukkan 10-13 digit angka.');
                return false;
            }
            
            // Generate session ID
            const session_id = 'guest_' + phone + '_' + Date.now();
            
            // Save customer data
            customerData = { name, phone, session_id };
            localStorage.setItem('customerData', JSON.stringify(customerData));
            
            console.log('Customer data saved:', customerData);
            
            // Show chat interface
            document.getElementById('customerForm').style.display = 'none';
            document.getElementById('chatInterface').style.display = 'block';
            document.getElementById('displayName').textContent = name;
            
            // Load chat messages
            loadChatMessages();
            startChatRefresh();
            
            // Scroll chat to bottom
            setTimeout(() => {
                const chatBody = document.getElementById('chatBody');
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 100);
            
            return false;
        }

        function sendQuickReply(message) {
            console.log('Quick reply clicked:', message);
            
            if (!customerData.session_id) {
                console.error('No session_id found');
                return;
            }
            
            // Add message to UI immediately
            addMessageToUI(message, 'user');
            
            // Send to server
            fetch('chat_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'send',
                    session_id: customerData.session_id,
                    name: customerData.name,
                    phone: customerData.phone,
                    message: message
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Quick reply sent successfully');
                } else {
                    console.error('Failed to send quick reply:', data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function contactWhatsApp(message = '') {
            const phone = '6289782231988'; // WhatsApp number with country code
            
            // Build message with customer data
            let waMessage = '';
            if (customerData.name && customerData.phone) {
                waMessage = `Halo Perfect Wedding! 👋\n\n`;
                waMessage += `Nama: ${customerData.name}\n`;
                waMessage += `No. WA: ${customerData.phone}\n\n`;
                waMessage += message || 'Saya ingin konsultasi tentang paket wedding.';
            } else {
                waMessage = message || 'Halo Perfect Wedding! Saya ingin konsultasi tentang paket wedding.';
            }
            
            const text = encodeURIComponent(waMessage);
            const url = `https://wa.me/${phone}?text=${text}`;
            window.open(url, '_blank');
        }

        // Auto show chat badge after 3 seconds
        setTimeout(() => {
            const chatBadge = document.getElementById('chatBadge');
            if (chatBadge) {
                chatBadge.style.display = 'flex';
            }
        }, 3000);

        // Clear customer data function (for testing)
        function clearCustomerData() {
            localStorage.removeItem('customerData');
            customerData = { name: '', phone: '' };
            console.log('Customer data cleared!');
        }
    </script>
</body>
</html>
           