<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JasaKita - Marketplace Jasa Profesional Terpercaya</title>
    <!-- Menggunakan Font Google: Poppins untuk tampilan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Menggunakan Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- CSS VARIABLES & RESET --- */
        :root {
            --primary-color: #4F46E5; /* Indigo */
            --primary-dark: #4338ca;
            --secondary-color: #10B981; /* Emerald Green */
            --text-dark: #1F2937;
            --text-gray: #6B7280;
            --bg-light: #F9FAFB;
            --white: #FFFFFF;
            --border-color: #E5E7EB;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 8px;
            --container-width: 1200px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-light);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: 0.3s;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        /* --- UTILITIES --- */
        .container {
            max-width: var(--container-width);
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: var(--radius);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .section-title p {
            color: var(--text-gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-new {
            background-color: #DBEAFE;
            color: #1E40AF;
        }

        /* --- HEADER --- */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-gray);
            font-weight: 500;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--primary-color);
        }

        .search-bar {
            display: flex;
            background: var(--bg-light);
            padding: 8px 16px;
            border-radius: 50px;
            border: 1px solid var(--border-color);
            width: 300px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 10px;
            font-family: inherit;
        }

        .auth-buttons {
            display: flex;
            gap: 10px;
        }

        /* --- HERO SECTION --- */
        .hero {
            padding: 4rem 0;
            background: linear-gradient(135deg, #EEF2FF 0%, #E0E7FF 100%);
            display: flex;
            align-items: center;
        }

        .hero-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .hero-text {
            flex: 1;
        }

        .hero-text h1 {
            font-size: 3rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
        }

        .hero-text span {
            color: var(--primary-color);
        }

        .hero-text p {
            font-size: 1.125rem;
            color: var(--text-gray);
            margin-bottom: 2rem;
            max-width: 500px;
        }

        .hero-cta-group {
            display: flex;
            gap: 1rem;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: flex-end;
        }

        .hero-image img {
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            max-width: 500px;
        }

        /* --- CATEGORIES --- */
        .categories {
            padding: 4rem 0;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background: var(--white);
            padding: 2rem 1rem;
            border-radius: var(--radius);
            text-align: center;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .category-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-5px);
        }

        .category-icon {
            width: 60px;
            height: 60px;
            background-color: #EEF2FF;
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .category-card h3 {
            font-size: 1rem;
            font-weight: 600;
        }

        /* --- SERVICES (LISTINGS) --- */
        .services {
            padding: 4rem 0;
            background-color: var(--white);
        }

        .filters {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            background: var(--white);
            cursor: pointer;
            font-size: 0.9rem;
            color: var(--text-gray);
            transition: 0.3s;
        }

        .filter-btn.active, .filter-btn:hover {
            background-color: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
            overflow: hidden;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-5px);
        }

        .service-image {
            height: 180px;
            overflow: hidden;
            position: relative;
        }

        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .service-card:hover .service-image img {
            transform: scale(1.05);
        }

        .service-content {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .seller-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .seller-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .seller-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .seller-level {
            font-size: 0.75rem;
            color: var(--text-gray);
        }

        .service-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.4;
            flex-grow: 1;
        }

        .service-title a:hover {
            color: var(--primary-color);
        }

        .service-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            color: #F59E0B; /* Amber for stars */
        }

        .rating-count {
            color: var(--text-gray);
            font-size: 0.8rem;
        }

        .service-footer {
            border-top: 1px solid var(--border-color);
            padding-top: 1rem;
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price-label {
            font-size: 0.75rem;
            color: var(--text-gray);
            text-transform: uppercase;
            font-weight: 600;
        }

        .price-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        /* --- FEATURES / WHY US --- */
        .features {
            padding: 5rem 0;
            background-color: var(--bg-light);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-item {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .feature-icon {
            font-size: 2rem;
            color: var(--secondary-color);
            flex-shrink: 0;
        }

        .feature-text h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .feature-text p {
            color: var(--text-gray);
            font-size: 0.95rem;
        }

        /* --- CTA SECTION --- */
        .cta-section {
            padding: 4rem 0;
            background: var(--primary-color);
            color: var(--white);
            text-align: center;
            border-radius: var(--radius);
            margin: 4rem auto;
            max-width: var(--container-width);
        }

        .cta-section h2 {
            margin-bottom: 1rem;
            font-size: 2rem;
        }

        .cta-section p {
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-section .btn {
            background-color: var(--white);
            color: var(--primary-color);
        }
        
        .cta-section .btn:hover {
            background-color: #f3f4f6;
        }

        /* --- FOOTER --- */
        footer {
            background-color: #111827;
            color: #9CA3AF;
            padding: 4rem 0 1rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand h2 {
            color: var(--white);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-col h3 {
            color: var(--white);
            margin-bottom: 1.25rem;
            font-size: 1.1rem;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a:hover {
            color: var(--white);
        }

        .newsletter-form {
            display: flex;
            margin-top: 1rem;
        }

        .newsletter-form input {
            padding: 10px;
            border-radius: 4px 0 0 4px;
            border: none;
            flex: 1;
            outline: none;
        }

        .newsletter-form button {
            padding: 10px 16px;
            border-radius: 0 4px 4px 0;
            background-color: var(--primary-color);
            color: white;
            border: none;
            cursor: pointer;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 992px) {
            .hero-container {
                flex-direction: column;
                text-align: center;
            }
            
            .hero-text h1 {
                font-size: 2.5rem;
            }

            .hero-cta-group {
                justify-content: center;
            }

            .hero-image {
                justify-content: center;
                width: 100%;
            }
            
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none; /* In a real app, integrate hamburger menu */
            }
            
            .search-bar {
                display: none; /* Hide on small mobile for simplicity */
            }

            .hero-text h1 {
                font-size: 2rem;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

         /* MODAL */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .modal-box {
            background: white;
            padding: 2rem;
            width: 100%;
            max-width: 400px;
            border-radius: 8px;
            position: relative;
        }

        .modal-box input {
            width: 100%;
            padding: 10px;
            margin-bottom: 1rem;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 22px;
            cursor: pointer;
        }
    </style>

    @stack('styles')
</head>

<!-- MODAL REGISTER -->
<div id="registerModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-modal-register">&times;</span>

        <h3 style="text-align:center;margin-bottom:1rem;">Daftar</h3>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>

            <select name="role" required style="width:100%;padding:10px;margin-bottom:1rem;border-radius:6px;border:1px solid #ddd;">
                <option value="">-- Pilih Role --</option>
                <option value="client">Client</option>
                <option value="freelancer">Freelancer</option>
            </select>

            <button type="submit" class="btn btn-primary" style="width:100%;">Daftar</button>
        </form>
    </div>
</div>


<!-- MODAL LOGIN -->
<div id="loginModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-modal">&times;</span>

        <h3 style="text-align:center;margin-bottom:1rem;">Login</h3>

        <form method="POST" action="{{ route('login') }}">
    @csrf

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <div style="text-align:right; margin-bottom:1rem;">
        <a href="{{ route('password.request') }}"
           style="font-size:0.85rem; color:#4F46E5;">
            Lupa password?
        </a>
    </div>

    <button type="submit" class="btn btn-primary" style="width:100%;">
        Masuk
    </button>
</form>
    </div>
</div>

<!-- JAVASCRIPT (WAJIB DI SINI) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnLogin = document.getElementById('btnLogin');
        const modal = document.getElementById('loginModal');
        const closeBtn = document.querySelector('.close-modal');

        if (btnLogin) {
            btnLogin.onclick = () => modal.style.display = 'flex';
        }

        if (closeBtn) {
            closeBtn.onclick = () => modal.style.display = 'none';
        }

        window.onclick = function (e) {
            if (e.target === modal) modal.style.display = 'none';
        };
    });
</script>

@stack('scripts')
<body>

    <!-- HEADER -->
    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo">
                    <i class="fa-solid fa-briefcase"></i> JasaKita
                </a>
                
                <div class="search-bar">
                    <i class="fa-solid fa-magnifying-glass" style="color: var(--text-gray);"></i>
                    <input type="text" placeholder="Cari jasa (ex: Logo, Website)...">
                </div>

                <ul class="nav-links">
                    <li><a href="#" class="active">Beranda</a></li>
                    <li><a href="#categories">Kategori</a></li>
                    <li><a href="#services">Eksplorasi</a></li>
                    <li><a href="#features">Tentang Kami</a></li>
                </ul>

                <div class="auth-buttons">
                     <button class="btn btn-outline" id="btnLogin">Masuk</button>
                    <button class="btn btn-primary" id="btnRegister">Daftar</button>



                </div>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container hero-container">
            <div class="hero-text">
                <h1>Temukan Jasa Freelancer <br><span>Profesional & Terpercaya</span></h1>
                <p>Platform marketplace jasa nomor #1 di Indonesia. Mulai dari desain grafis, penulisan, hingga pemrograman, semuanya ada di JasaKita.</p>
                <div class="hero-cta-group">
                    <a href="#services" class="btn btn-primary">Cari Jasa</a>
                    <a href="#" class="btn btn-outline">Jadi Freelancer</a>
                </div>
            </div>
            <div class="hero-image">
                <!-- Placeholder image representing collaboration/work -->
                <img src="https://picsum.photos/seed/jasakita_hero/500/400" alt="Tim bekerja sama">
            </div>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="categories" id="categories">
        <div class="container">
            <div class="section-title">
                <h2>Kategori Populer</h2>
                <p>Pilih kategori yang sesuai dengan kebutuhan bisnis atau proyek Anda saat ini.</p>
            </div>
            
            <div class="category-grid">
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-pen-nib"></i></div>
                    <h3>Desain Grafis</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-code"></i></div>
                    <h3>Web Dev</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-bullhorn"></i></div>
                    <h3>Digital Marketing</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-video"></i></div>
                    <h3>Video & Animasi</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-language"></i></div>
                    <h3>Penulisan & Terjemahan</h3>
                </div>
                <div class="category-card">
                    <div class="category-icon"><i class="fa-solid fa-music"></i></div>
                    <h3>Musik & Audio</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED SERVICES -->
    <section class="services" id="services">
        <div class="container">
            <div class="section-title">
                <h2>Jasa Pilihan Terbaik</h2>
                <p>Layanan berkualitas tinggi yang direkomendasikan untuk Anda.</p>
            </div>

            <div class="filters">
                <button class="filter-btn active">Semua</button>
                <button class="filter-btn">Desain</button>
                <button class="filter-btn">Teknologi</button>
                <button class="filter-btn">Pemasaran</button>
                <button class="filter-btn">Bisnis</button>
            </div>

            <div class="service-grid">
                <!-- Service Card 1 -->
                <div class="service-card">
                    <div class="service-image">
                        <span class="badge badge-new" style="position: absolute; top: 10px; left: 10px;">Baru</span>
                        <img src="https://picsum.photos/seed/webdesign/400/300" alt="Jasa Desain Web">
                    </div>
                    <div class="service-content">
                        <div class="seller-info">
                            <img src="https://picsum.photos/seed/avatar1/50/50" alt="Avatar" class="seller-avatar">
                            <div>
                                <div class="seller-name">Budi Santoso</div>
                                <div class="seller-level">Level Seller: Top Rated</div>
                            </div>
                        </div>
                        <h3 class="service-title"><a href="#">Jasa Pembuatan Website Landing Page Responsif & SEO Friendly</a></h3>
                        <div class="service-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <span class="rating-count">(48)</span>
                        </div>
                        <div class="service-footer">
                            <div>
                                <div class="price-label">Mulai dari</div>
                                <div class="price-value">Rp 500.000</div>
                            </div>
                            <i class="fa-regular fa-heart" style="cursor: pointer; color: var(--text-gray);"></i>
                        </div>
                    </div>
                </div>

                <!-- Service Card 2 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://picsum.photos/seed/logo/400/300" alt="Jasa Logo">
                    </div>
                    <div class="service-content">
                        <div class="seller-info">
                            <img src="https://picsum.photos/seed/avatar2/50/50" alt="Avatar" class="seller-avatar">
                            <div>
                                <div class="seller-name">Creative Studio</div>
                                <div class="seller-level">Level Seller: 2</div>
                            </div>
                        </div>
                        <h3 class="service-title"><a href="#">Desain Logo Minimalis untuk UMKM & Startup Modern</a></h3>
                        <div class="service-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                            <span class="rating-count">(12)</span>
                        </div>
                        <div class="service-footer">
                            <div>
                                <div class="price-label">Mulai dari</div>
                                <div class="price-value">Rp 150.000</div>
                            </div>
                            <i class="fa-regular fa-heart" style="cursor: pointer; color: var(--text-gray);"></i>
                        </div>
                    </div>
                </div>

                <!-- Service Card 3 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://picsum.photos/seed/writing/400/300" alt="Jasa Artikel">
                    </div>
                    <div class="service-content">
                        <div class="seller-info">
                            <img src="https://picsum.photos/seed/avatar3/50/50" alt="Avatar" class="seller-avatar">
                            <div>
                                <div class="seller-name">Siti Aminah</div>
                                <div class="seller-level">Level Seller: 1</div>
                            </div>
                        </div>
                        <h3 class="service-title"><a href="#">Jasa Penulisan Artikel SEO Bahasa Indonesia 1000 Kata</a></h3>
                        <div class="service-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <span class="rating-count">(105)</span>
                        </div>
                        <div class="service-footer">
                            <div>
                                <div class="price-label">Mulai dari</div>
                                <div class="price-value">Rp 75.000</div>
                            </div>
                            <i class="fa-regular fa-heart" style="cursor: pointer; color: var(--text-gray);"></i>
                        </div>
                    </div>
                </div>

                <!-- Service Card 4 -->
                <div class="service-card">
                    <div class="service-image">
                        <img src="https://picsum.photos/seed/socialmedia/400/300" alt="Social Media">
                    </div>
                    <div class="service-content">
                        <div class="seller-info">
                            <img src="https://picsum.photos/seed/avatar4/50/50" alt="Avatar" class="seller-avatar">
                            <div>
                                <div class="seller-name">Digital Pro</div>
                                <div class="seller-level">Level Seller: 3</div>
                            </div>
                        </div>
                        <h3 class="service-title"><a href="#">Manajemen Akun Instagram & Konten Feed Selama 1 Bulan</a></h3>
                        <div class="service-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <i class="fa-regular fa-star"></i>
                            <span class="rating-count">(28)</span>
                        </div>
                        <div class="service-footer">
                            <div>
                                <div class="price-label">Mulai dari</div>
                                <div class="price-value">Rp 1.500.000</div>
                            </div>
                            <i class="fa-regular fa-heart" style="cursor: pointer; color: var(--text-gray);"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="#" class="btn btn-outline">Lihat Semua Jasa</a>
            </div>
        </div>
    </section>

    <!-- WHY JASAKITA -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa JasaKita?</h2>
                <p>Kami memastikan proyek Anda selesai dengan aman dan memuaskan.</p>
            </div>

            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="feature-text">
                        <h3>Pembayaran Aman</h3>
                        <p>Dana disimpan terlebih dahulu oleh JasaKita dan hanya akan disalurkan ke freelancer setelah pekerjaan selesai.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="feature-text">
                        <h3>Pengerjaan Cepat</h3>
                        <p>Temukan freelancer yang siap bekerja secara kilat (24 jam) untuk kebutuhan mendesak Anda.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-star"></i></div>
                    <div class="feature-text">
                        <h3>Freelancer Terverifikasi</h3>
                        <p>Setiap freelancer melalui proses verifikasi identitas untuk memastikan kualitas dan keamanan.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
                    <div class="feature-text">
                        <h3>Dukungan 24/7</h3>
                        <p>Tim support kami siap membantu menyelesaikan masalah atau pertanyaan Anda kapan saja.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <div class="container">
        <section class="cta-section">
            <h2>Punya Keahlian? Mulai Hasilkan Uang</h2>
            <p>Gabung menjadi freelancer di JasaKita dan temukan ribuan klien potensial.</p>
            <a href="#" class="btn">Buka Jasa Sekarang</a>
        </section>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h2><i class="fa-solid fa-briefcase"></i> JasaKita</h2>
                    <p>Platform marketplace jasa freelancer terbesar dan terpercaya di Indonesia untuk menghubungkan talenta dengan peluang.</p>
                    <div style="margin-top: 1rem; display: flex; gap: 1rem;">
                        <a href="#"><i class="fa-brands fa-facebook fa-lg"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter fa-lg"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram fa-lg"></i></a>
                        <a href="#"><i class="fa-brands fa-linkedin fa-lg"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h3>Kategori</h3>
                    <ul class="footer-links">
                        <li><a href="#">Desain Grafis</a></li>
                        <li><a href="#">Pemrograman</a></li>
                        <li><a href="#">Penulisan</a></li>
                        <li><a href="#">Digital Marketing</a></li>
                        <li><a href="#">Video & Animasi</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Perusahaan</h3>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Ketentuan Layanan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Bantuan</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Berlangganan</h3>
                    <p style="font-size: 0.9rem; margin-bottom: 1rem;">Dapatkan info promo dan tips freelancing terbaru.</p>
                    <form class="newsletter-form" onsubmit="event.preventDefault();">
                        <input type="email" placeholder="Email Anda">
                        <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2023 JasaKita Indonesia. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Simple Script for Filter Interaction (Visual Only) -->
    <script>
        const filterBtns = document.querySelectorAll('.filter-btn');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
            });
        });
    </script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Login modal
    const btnLogin = document.getElementById('btnLogin');
    const loginModal = document.getElementById('loginModal');
    const closeLogin = document.querySelector('.close-modal');

    if (btnLogin) btnLogin.onclick = () => loginModal.style.display = 'flex';
    if (closeLogin) closeLogin.onclick = () => loginModal.style.display = 'none';
    window.onclick = function (e) {
        if (e.target === loginModal) loginModal.style.display = 'none';
    };

    // Register modal
    const btnRegister = document.getElementById('btnRegister');
    const registerModal = document.getElementById('registerModal');
    const closeRegister = document.querySelector('.close-modal-register');

    if (btnRegister) btnRegister.onclick = () => registerModal.style.display = 'flex';
    if (closeRegister) closeRegister.onclick = () => registerModal.style.display = 'none';
    window.onclick = function (e) {
        if (e.target === registerModal) registerModal.style.display = 'none';
    };
});
</script>

</body>
</html>