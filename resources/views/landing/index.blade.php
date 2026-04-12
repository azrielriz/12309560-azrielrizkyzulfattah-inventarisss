{{-- ============================== --}}
{{-- LANDING PAGE --}}
{{-- Extends: layouts.landing --}}
{{-- ============================== --}}
@extends('layouts.landing')

@section('title', 'Inventory Management - SMK Wikrama Bogor')

@section('content')

    {{-- Navbar Section --}}
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-landing fixed-top">
        <div class="container">
            {{-- Brand --}}
            <a class="navbar-brand" href="#hero">
                <span class="brand-icon">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                Inventaris
            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarContent"
                    aria-controls="navbarContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <i class="bi bi-list fs-4"></i>
            </button>

            {{-- Nav Links --}}
            <div class="collapse navbar-collapse" id="navbarContent">
                {{-- Login Button --}}
                <div class="d-flex ms-auto">
                    <button type="button" class="btn btn-login" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section id="hero" class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                {{-- Left Content --}}
                <div class="col-lg-6 text-center text-lg-start">
                    {{-- Badge --}}
                    <div class="hero-badge animate-fade-up" data-aos="fade-up">
                        <i class="bi bi-stars"></i>
                        Inventory Management System
                    </div>

                    {{-- Title --}}
                    <h1 class="hero-title animate-fade-up delay-1" data-aos="fade-up" data-aos-delay="100">
                        Inventory Management of
                        <span id="typedText">SMK Wikrama</span><span class="typed-cursor">|</span>
                    </h1>

                    {{-- Subtitle --}}
                    <p class="hero-subtitle animate-fade-up delay-2" data-aos="fade-up" data-aos-delay="200">
                        Management of incoming and outgoing items at SMK Wikrama Bogor. Sistem inventaris modern, cepat, dan mudah digunakan.
                    </p>

                    {{-- CTA Buttons --}}
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start animate-fade-up delay-3" data-aos="fade-up" data-aos-delay="300">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-cta">
                                    Dashboard <i class="bi bi-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-cta">
                                    Mulai Sekarang <i class="bi bi-arrow-right"></i>
                                </a>
                            @endauth
                        @endif
                        <a href="#flow" class="btn btn-outline-secondary rounded-pill px-4 d-flex align-items-center gap-2" style="font-weight:600;">
                            <i class="bi bi-play-circle"></i> Pelajari Lebih
                        </a>
                    </div>

                    {{-- Stats --}}
                    <div class="hero-stats animate-fade-up delay-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="hero-stat">
                            <div class="stat-value scroll-animate" data-count="500" data-suffix="+">0</div>
                            <div class="stat-label">Items Managed</div>
                        </div>
                        <div class="hero-stat">
                            <div class="stat-value scroll-animate" data-count="50" data-suffix="+">0</div>
                            <div class="stat-label">Rooms</div>
                        </div>
                        <div class="hero-stat">
                            <div class="stat-value"><span>24</span>/7</div>
                            <div class="stat-label">Monitoring</div>
                        </div>
                    </div>
                </div>

                {{-- Right Image --}}
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                    <div class="hero-image text-center">
                        <img src="{{ asset('assets/images/hero-illustration.png') }}"
                             alt="Inventory Management Illustration"
                             class="img-fluid"
                             loading="eager">
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- System Flow Section --}}
    <section id="flow" class="flow-section">
        <div class="container">

            {{-- Section Header --}}
            <div class="text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="bi bi-diagram-3"></i> Alur Sistem
                </span>
                <h2 class="section-title">Our System Flow</h2>
                <p class="section-subtitle">
                    Alur kerja sistem inventaris yang terstruktur dan mudah dipahami untuk pengelolaan barang yang efisien.
                </p>
            </div>

            {{-- Flow Cards --}}
            <div class="row g-4">

                {{-- Card 1: Items Data --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="flow-card">
                        <span class="flow-step-number">01</span>
                        <div class="flow-card-icon icon-orange">
                            <i class="bi bi-clipboard-data"></i>
                        </div>
                        <h4 class="flow-card-title">Items Data</h4>
                        <p class="flow-card-desc">
                            Kelola data barang inventaris secara lengkap dengan kategori, kondisi, dan detail informasi.
                        </p>
                    </div>
                </div>

                {{-- Card 2: Management Distribution --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="flow-card">
                        <span class="flow-step-number">02</span>
                        <div class="flow-card-icon icon-green">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="flow-card-title">Management Distribution</h4>
                        <p class="flow-card-desc">
                            Distribusi barang ke berbagai ruangan dan lokasi dengan tracking yang transparan.
                        </p>
                    </div>
                </div>

                {{-- Card 3: Manage Lending --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="flow-card">
                        <span class="flow-step-number">03</span>
                        <div class="flow-card-icon icon-blue">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <h4 class="flow-card-title">Manage Lending</h4>
                        <p class="flow-card-desc">
                            Sistem peminjaman barang dengan pencatatan waktu pengembalian secara otomatis.
                        </p>
                    </div>
                </div>

                {{-- Card 4: All Our Rooms --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="flow-card">
                        <span class="flow-step-number">04</span>
                        <div class="flow-card-icon icon-teal">
                            <i class="bi bi-building"></i>
                        </div>
                        <h4 class="flow-card-title">All Our Rooms</h4>
                        <p class="flow-card-desc">
                            Pantau semua ruangan beserta inventaris yang tersedia di setiap lokasi.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="features-section">
        <div class="container">

            {{-- Section Header --}}
            <div class="text-center" data-aos="fade-up">
                <span class="section-badge">
                    <i class="bi bi-lightning-charge"></i> Fitur Unggulan
                </span>
                <h2 class="section-title">Kenapa Memilih Sistem Kami?</h2>
                <p class="section-subtitle">
                    Fitur-fitur canggih untuk memudahkan pengelolaan inventaris di sekolah Anda.
                </p>
            </div>

            {{-- Feature Grid --}}
            <div class="row g-4">

                {{-- Feature 1 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Keamanan Data</h5>
                            <p class="feature-desc">
                                Data inventaris terlindungi dengan sistem autentikasi dan otorisasi yang aman.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Feature 2 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Real-time Dashboard</h5>
                            <p class="feature-desc">
                                Pantau kondisi inventaris secara real-time melalui dashboard yang informatif.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Feature 3 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Responsive Design</h5>
                            <p class="feature-desc">
                                Akses sistem dari perangkat apapun — desktop, tablet, maupun smartphone.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Feature 4 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Laporan Otomatis</h5>
                            <p class="feature-desc">
                                Generate laporan inventaris secara otomatis dalam berbagai format yang dibutuhkan.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Feature 5 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Multi-User Access</h5>
                            <p class="feature-desc">
                                Mendukung banyak pengguna dengan role dan hak akses yang disesuaikan.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Feature 6 --}}
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div>
                            <h5 class="feature-title">Riwayat Aktivitas</h5>
                            <p class="feature-desc">
                                Lacak setiap perubahan dan aktivitas pada data inventaris dengan log yang detail.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section id="cta" class="cta-section">
        <div class="container position-relative" style="z-index:2;">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8" data-aos="zoom-in">
                    <h2 class="cta-title">Siap Mengelola Inventaris dengan Lebih Baik?</h2>
                    <p class="cta-text">
                        Mulai gunakan sistem inventaris modern untuk memudahkan pengelolaan barang di SMK Wikrama Bogor.
                    </p>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-cta">
                                Buka Dashboard <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-cta">
                                Login Sekarang <i class="bi bi-arrow-right"></i>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Footer Section --}}
    <footer id="contact" class="footer-section">
        <div class="container">
            <div class="row g-4">

                {{-- Footer Brand --}}
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="footer-brand">
                        <span class="brand-icon">
                            <i class="bi bi-box-seam-fill"></i>
                        </span>
                        Inventaris
                    </div>
                    <p class="footer-desc">
                        Sistem manajemen inventaris modern untuk SMK Wikrama Bogor. Kelola barang dengan efisien dan transparan.
                    </p>
                    <div class="footer-social">
                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <h6 class="footer-title">Our Guidelines</h6>
                    <ul class="footer-links">
                        <li><a href="#hero"><i class="bi bi-chevron-right"></i> Home</a></li>
                        <li><a href="#flow"><i class="bi bi-chevron-right"></i> System Flow</a></li>
                        <li><a href="#features"><i class="bi bi-chevron-right"></i> Features</a></li>
                        @if (Route::has('login'))
                            <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right"></i> Login</a></li>
                        @endif
                    </ul>
                </div>

                {{-- Resources --}}
                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <h6 class="footer-title">Resources</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Documentation</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Terms of Service</a></li>
                    </ul>
                </div>

                {{-- Contact Info --}}
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <h6 class="footer-title">Our Address</h6>
                    <div class="footer-contact-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Jl. Raya Wangun Kel. Sindangsari,<br>Kec. Bogor Timur, Bogor</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-envelope-fill"></i>
                        <span>info@smkwikrama.sch.id</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>(0251) 8242411</span>
                    </div>
                </div>

            </div>

            {{-- Footer Bottom --}}
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; {{ date('Y') }} <strong>SMK Wikrama Bogor</strong>. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    {{-- Login Modal --}}
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 8px;">
                <div class="modal-header border-0 justify-content-center pt-4 pb-0">
                    <h4 class="modal-title fw-normal" id="loginModalLabel" style="font-size: 1.5rem; letter-spacing: 0.5px;">Login</h4>
                </div>
                <div class="modal-body px-5 pt-3 pb-5">
                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label text-dark" style="font-size: 0.95rem;">Email</label>
                            <input type="email" class="form-control shadow-none" id="email" name="email" placeholder="Email" required 
                                   style="background-color: #fcfcfc; border: 1px solid #f0f0f0; border-radius: 4px; padding: 0.6rem 0.8rem; font-size: 0.9rem;">
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label text-dark" style="font-size: 0.95rem;">Password</label>
                            <input type="password" class="form-control shadow-none" id="password" name="password" placeholder="Password" required 
                                   style="background-color: #fcfcfc; border: 1px solid #f0f0f0; border-radius: 4px; padding: 0.6rem 0.8rem; font-size: 0.9rem;">
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <button type="button" class="btn text-white shadow-none" data-bs-dismiss="modal" 
                                    style="background-color: #fe774f; border-color: #fe774f; border-radius: 4px; padding: 0.5rem 1.5rem; font-size: 0.95rem;">Close</button>
                            <button type="submit" class="btn text-white shadow-none" 
                                    style="background-color: #55dea8; border-color: #55dea8; border-radius: 4px; padding: 0.5rem 1.5rem; font-size: 0.95rem;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

