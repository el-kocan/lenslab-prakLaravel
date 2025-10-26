<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LensLab - Sewa Kamera Profesional</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

        <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container"> 
            <a class="navbar-brand" href="#">
                    <img src="/assets/img/logo-blue.svg" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#navbarNav" 
                            aria-controls="navbarNav" 
                            aria-expanded="false" 
                            aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0"> 
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#">Items</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#contact-section">Contact</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link nav-link-custom text-danger" href="#">Admin Panel</a>
                    </li> -->
                </ul>
                <div class="d-flex"> 
                        <a class="btn btn-signup-custom" href="{{ route('register') }}">Sign up</a>
                        <a class="btn btn-login-custom" href="{{ route('login') }}">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- SECTION HERO -->
<section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center mt-4">
                <div class="col-lg-6 slide-in-left">
                    <h1 class="hero-title">Sewa Kamera Profesional Jadi Mudah!</h1>
                    <p class="hero-text">
                        Nikmati berbagai peralatan fotografi kelas atas dengan harga bersahabat di Jogja. LensLab juga menyediakan berbagai jenis kamera, lensa, tripod, dan peralatan multimedia lainnya.
                    </p>
                    <a href="#" class="btn btn-primary btn-lg">Lihat Katalog</a>
                    <a href="#" class="btn btn-outline-secondary btn-lg ms-2">Daftar Sekarang</a>
                </div>
                <div class="col-lg-6 text-center slide-in-right">
                    <img src="/assets/img/hero-camera.png" alt="Canon Camera" class="camera-image">
                </div>
            </div>
        </div>
    </section>

<!-- SECTION KEUNGGULAN / WHY US -->
<section class="why-us-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 fade-in" style="animation-delay: 0.1s;">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-shield-check"></i></div>
                    <h5>Peralatan Terjamin</h5>
                    <p class="text-muted">Semua gear kami terawat dengan baik dan diperiksa sebelum disewakan untuk memastikan kualitas terbaik.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in" style="animation-delay: 0.2s;">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-camera-reels"></i></div>
                    <h5>Pilihan Lengkap</h5>
                    <p class="text-muted">Dari kamera DSLR, Mirrorless, lensa, hingga gimbal dan lighting, kami punya semua yang Anda butuhkan.</p>
                </div>
            </div>
            <div class="col-md-4 fade-in" style="animation-delay: 0.3s;">
                <div class="feature-card">
                    <div class="icon"><i class="bi bi-tag"></i></div>
                    <h5>Harga Kompetitif</h5>
                    <p class="text-muted">Nikmati harga sewa harian yang terjangkau dengan berbagai pilihan paket sesuai budget Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION "OUR CHOICE" (Sama seperti di dashboard) -->
<section class="our-choice-section">
    <div class="container">
        <div class="section-header text-center fade-in">
            <h2>Pilihan Populer</h2>
        </div>
        <div class="row g-4">
            <p class="text-center">Item pilihan akan segera ditampilkan.</p>
        </div>
    </div>
</section>

<!-- SECTION ULASAN / REVIEW -->
<section class="review-section">
    <div class="container">
        <div class="section-header text-center fade-in">
            <h2>Apa Kata Mereka?</h2>
        </div>
        <div class="row g-4">
            <p class="text-center">Jadilah yang pertama memberikan ulasan!</p>
        </div>
    </div>
</section>

<!-- SECTION "FINAL CALL TO ACTION" -->
<section class="final-cta-section">
    <div class="container text-center fade-in">
        <h2 class="display-5">Siap untuk Proyek Anda Berikutnya?</h2>
        <p class="lead">
            Jangan biarkan peralatan membatasi kreativitas Anda. Jelajahi katalog lengkap kami atau daftar sekarang untuk memulai pengalaman sewa terbaik.
        </p>
        <a href="#" class="btn btn-primary btn-lg">Lihat Katalog
        </a>
    </div>
</section>

<button class="scroll-to-top" id="scrollToTop" onclick="scrollToTop()">
    <i class="bi bi-arrow-up"></i>
</button>

<footer class="footer-custom py-3" id="contact-section">
        <div class="container">
            <div class="row mt-4">
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <a class="footer-brand-custom mb-3 d-inline-flex align-items-center" href="#">
                        <img src="/assets/img/logo-black.svg" alt="Logo">
                    </a>
                    <p class="footer-description text-muted">
                        We are here to provide convenience and improve your camera rental experience.
                    </p>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <h5 class="footer-heading mb-3">Follow Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="https://www.instagram.com/xurzkie?igsh=ZHFneHcyOGZpeXpx" class="social-link">
                                <i class="bi bi-instagram"></i> Instagram
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://discord.com/users/667611557508677633" target="_blank" class="social-link">
                                <i class="bi bi-discord"></i> Discord
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="https://www.tiktok.com/@xurzkie?_t=ZS-8xLu3Wd73GT&_r=1" target="_blank" class="social-link">
                                <i class="bi bi-tiktok"></i> TikTok
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <h5 class="footer-heading mb-3">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 text-muted">
                            <i class="bi bi-whatsapp me-2"></i> 0877-4800-2870
                        </li>
                        <li class="mb-2 text-muted">
                            <i class="bi bi-envelope-fill me-2"></i> lenslab2112@gmail.com
                        </li>
                        <li class="mb-2 text-muted">
                            <i class="bi bi-geo-alt-fill me-2"></i> Kaliurang St No.KM. 5 No. 23, Karang Wuni, Caturtunggal, Depok, Sleman Regency, Special Region of Yogyakarta 55281
                        </li>
                        <li class="mb-2">
                            <a href="https://maps.app.goo.gl/QPanChAz5ZYnrb2u6" target="_blank" class="footer-link">
                                <i class="bi bi-map me-2"></i> View on Google Maps
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0 text-center text-md-start">
                    <h5 class="footer-heading mb-3">Our Location</h5>
                    <div class="map-container rounded shadow-sm">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1830.1183575204138!2d110.37967411616872!3d-7.760716290181095!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5985081fdbb3%3A0x64423251ddd8294c!2sDOSS%20Jogja!5e0!3m2!1sen!2sid!4v1749836712345!5m2!1sen!2sid"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            <div class="row mt-4 pt-3 border-top text-center">
                <div class="col-12">
                    <p class="footer-copyright mb-0">
                        &copy; 2025 All Rights Reserved By LensLab.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Scroll to top function
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Show/hide scroll to top button
        window.addEventListener('scroll', function() {
            const scrollToTopBtn = document.getElementById('scrollToTop');
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.display = 'block';
                scrollToTopBtn.style.opacity = '1';
            } else {
                scrollToTopBtn.style.opacity = '0';
                setTimeout(() => {
                    if (window.pageYOffset <= 300) {
                        scrollToTopBtn.style.display = 'none';
                    }
                }, 300);
            }
        });

        // Initialize scroll to top button
        document.addEventListener('DOMContentLoaded', function() {
            const scrollToTopBtn = document.getElementById('scrollToTop');
            scrollToTopBtn.style.display = 'none';
            scrollToTopBtn.style.opacity = '0';
        });
    </script>
</body>
</html>
