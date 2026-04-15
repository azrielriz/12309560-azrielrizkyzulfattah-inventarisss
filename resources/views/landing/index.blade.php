{{-- ============================== --}}
{{-- LANDING PAGE --}}
{{-- Extends: layouts.landing --}}
{{-- ============================== --}}
@extends('layouts.landing')

@section('title', 'Inventory Management - SMK Wikrama Bogor')

@push('styles')
<style>
/* ── Root variables ── */
:root {
  --primary:        #185FA5;
  --primary-light:  #E6F1FB;
  --primary-mid:    #B5D4F4;
  --primary-dark:   #0C447C;

  --accent-orange:      #FAEEDA;
  --accent-orange-icon: #BA7517;
  --accent-green:       #EAF3DE;
  --accent-green-icon:  #3B6D11;
  --accent-teal:        #E1F5EE;
  --accent-teal-icon:   #0F6E56;

  --surface:        #ffffff;
  --surface-alt:    #f7f8fa;
  --border:         rgba(0,0,0,.09);
  --text-primary:   #1a1a1a;
  --text-secondary: #5c6470;
  --text-muted:     #9ca3af;

  --radius-sm:   6px;
  --radius-md:  10px;
  --radius-lg:  14px;
  --radius-xl:  20px;
  --radius-pill:999px;
}

/* ── Base ── */
body {
  font-family: 'Inter', sans-serif;
  color: var(--text-primary);
  background: var(--surface-alt);
}

/* ============================================================
   NAVBAR
   ============================================================ */
.navbar-landing {
  background: rgba(255,255,255,.92);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
  padding: .75rem 0;
  transition: box-shadow .2s;
}
.navbar-landing.scrolled {
  box-shadow: 0 2px 16px rgba(0,0,0,.07);
}
.navbar-landing .navbar-brand {
  display: flex;
  align-items: center;
  gap: .5rem;
  font-size: 1rem;
  font-weight: 600;
  color: var(--text-primary);
  text-decoration: none;
}
.navbar-landing .brand-icon {
  width: 34px;
  height: 34px;
  background: var(--primary-light);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--primary);
  font-size: 1rem;
}
.btn-login {
  background: var(--primary);
  color: #fff !important;
  border: none;
  border-radius: var(--radius-md);
  padding: .45rem 1.1rem;
  font-size: .875rem;
  font-weight: 500;
  transition: background .2s, transform .15s;
}
.btn-login:hover {
  background: var(--primary-dark);
  transform: translateY(-1px);
}

/* ============================================================
   HERO
   ============================================================ */
.hero-section {
  padding: 7rem 0 5rem;
  background: var(--surface);
}
.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  background: var(--primary-light);
  color: var(--primary);
  font-size: .78rem;
  font-weight: 600;
  padding: .3rem .9rem;
  border-radius: var(--radius-pill);
  margin-bottom: 1.1rem;
  letter-spacing: .02em;
}
.hero-title {
  font-size: clamp(1.75rem, 4vw, 2.6rem);
  font-weight: 700;
  line-height: 1.25;
  letter-spacing: -.02em;
  margin-bottom: .85rem;
  color: var(--text-primary);
}
.hero-title span { color: var(--primary); }
.typed-cursor {
  color: var(--primary);
  animation: blink 1s infinite;
}
@keyframes blink {
  0%, 100% { opacity: 1; }
  50%       { opacity: 0; }
}
.hero-subtitle {
  font-size: .975rem;
  color: var(--text-secondary);
  line-height: 1.75;
  margin-bottom: 1.75rem;
  max-width: 480px;
}
.btn-cta {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  background: var(--primary);
  color: #fff;
  border: none;
  border-radius: var(--radius-md);
  padding: .6rem 1.4rem;
  font-size: .9rem;
  font-weight: 600;
  text-decoration: none;
  transition: background .2s, transform .15s, box-shadow .2s;
}
.btn-cta:hover {
  background: var(--primary-dark);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(24,95,165,.25);
}
.btn-outline-secondary-custom {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  background: transparent;
  color: var(--text-primary);
  border: 1.5px solid var(--border);
  border-radius: var(--radius-md);
  padding: .6rem 1.4rem;
  font-size: .9rem;
  font-weight: 600;
  text-decoration: none;
  transition: border-color .2s, background .2s, color .2s;
}
.btn-outline-secondary-custom:hover {
  border-color: var(--primary);
  color: var(--primary);
  background: var(--primary-light);
}
.hero-stats {
  display: flex;
  gap: 2.5rem;
  margin-top: 2rem;
  padding-top: 1.5rem;
  border-top: 1px solid var(--border);
}
.hero-stat .stat-value {
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--primary);
  line-height: 1;
}
.hero-stat .stat-label {
  font-size: .78rem;
  color: var(--text-muted);
  margin-top: .2rem;
  font-weight: 500;
}
.hero-image img {
  filter: drop-shadow(0 20px 40px rgba(24,95,165,.12));
}

/* ============================================================
   SECTION SHARED
   ============================================================ */
.section-badge {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  font-size: .78rem;
  font-weight: 600;
  padding: .3rem .9rem;
  border-radius: var(--radius-pill);
  margin-bottom: .6rem;
  letter-spacing: .02em;
}
.badge-green { background: var(--accent-green); color: var(--accent-green-icon); }
.badge-blue  { background: var(--primary-light); color: var(--primary); }
.section-title {
  font-size: clamp(1.3rem, 3vw, 1.75rem);
  font-weight: 700;
  letter-spacing: -.015em;
  margin-bottom: .5rem;
}
.section-subtitle {
  font-size: .94rem;
  color: var(--text-secondary);
  max-width: 520px;
  margin: 0 auto 2.5rem;
  line-height: 1.7;
}

/* ============================================================
   FLOW SECTION
   ============================================================ */
.flow-section {
  padding: 5rem 0;
  background: var(--surface-alt);
}
.flow-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  height: 100%;
  position: relative;
  transition: transform .2s, box-shadow .2s;
}
.flow-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(0,0,0,.07);
}
.flow-step-number {
  position: absolute;
  top: 1rem;
  right: 1rem;
  font-size: .72rem;
  font-weight: 700;
  color: var(--text-muted);
  letter-spacing: .05em;
}
.flow-card-icon {
  width: 44px;
  height: 44px;
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
  margin-bottom: 1rem;
}
.icon-orange { background: var(--accent-orange); color: var(--accent-orange-icon); }
.icon-green  { background: var(--accent-green);  color: var(--accent-green-icon);  }
.icon-blue   { background: var(--primary-light); color: var(--primary);            }
.icon-teal   { background: var(--accent-teal);   color: var(--accent-teal-icon);   }
.flow-card-title {
  font-size: .95rem;
  font-weight: 700;
  margin-bottom: .4rem;
}
.flow-card-desc {
  font-size: .85rem;
  color: var(--text-secondary);
  line-height: 1.65;
  margin: 0;
}

/* ============================================================
   FEATURES SECTION
   ============================================================ */
.features-section {
  padding: 5rem 0;
  background: var(--surface);
}
.feature-item {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  background: var(--surface-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 1.25rem 1.4rem;
  height: 100%;
  transition: border-color .2s, box-shadow .2s;
}
.feature-item:hover {
  border-color: var(--primary-mid);
  box-shadow: 0 4px 16px rgba(24,95,165,.08);
}
.feature-icon {
  width: 42px;
  height: 42px;
  min-width: 42px;
  background: var(--primary-light);
  color: var(--primary);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
}
.feature-title {
  font-size: .95rem;
  font-weight: 700;
  margin-bottom: .25rem;
}
.feature-desc {
  font-size: .85rem;
  color: var(--text-secondary);
  line-height: 1.65;
  margin: 0;
}

/* ============================================================
   CTA SECTION
   ============================================================ */
.cta-section {
  padding: 5rem 0;
  background: var(--primary);
  position: relative;
  overflow: hidden;
}
.cta-section::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse at 70% 50%, rgba(255,255,255,.06) 0%, transparent 70%);
  pointer-events: none;
}
.cta-title {
  font-size: clamp(1.3rem, 3vw, 1.8rem);
  font-weight: 700;
  color: #fff;
  margin-bottom: .75rem;
}
.cta-text {
  font-size: .95rem;
  color: var(--primary-mid);
  margin-bottom: 2rem;
  line-height: 1.7;
}
.cta-section .btn-cta {
  background: #fff;
  color: var(--primary);
}
.cta-section .btn-cta:hover {
  background: var(--primary-light);
  color: var(--primary-dark);
  box-shadow: 0 6px 20px rgba(0,0,0,.15);
}

/* ============================================================
   FOOTER
   ============================================================ */
.footer-section {
  background: var(--surface);
  border-top: 1px solid var(--border);
  padding: 4rem 0 0;
}
.footer-brand {
  display: flex;
  align-items: center;
  gap: .5rem;
  font-size: 1rem;
  font-weight: 700;
  margin-bottom: .75rem;
}
.footer-brand .brand-icon {
  width: 32px;
  height: 32px;
  background: var(--primary-light);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--primary);
  font-size: .9rem;
}
.footer-desc {
  font-size: .85rem;
  color: var(--text-secondary);
  line-height: 1.7;
  margin-bottom: 1.1rem;
}
.footer-social {
  display: flex;
  gap: .6rem;
}
.footer-social a {
  width: 34px;
  height: 34px;
  background: var(--surface-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text-secondary);
  font-size: .95rem;
  text-decoration: none;
  transition: background .2s, color .2s, border-color .2s;
}
.footer-social a:hover {
  background: var(--primary-light);
  color: var(--primary);
  border-color: var(--primary-mid);
}
.footer-title {
  font-size: .82rem;
  font-weight: 700;
  color: var(--text-primary);
  letter-spacing: .04em;
  text-transform: uppercase;
  margin-bottom: .85rem;
}
.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-links li { margin-bottom: .45rem; }
.footer-links li a {
  font-size: .875rem;
  color: var(--text-secondary);
  text-decoration: none;
  transition: color .15s;
}
.footer-links li a i {
  font-size: .65rem;
  margin-right: .25rem;
  opacity: .6;
}
.footer-links li a:hover { color: var(--primary); }
.footer-contact-item {
  display: flex;
  align-items: flex-start;
  gap: .6rem;
  font-size: .875rem;
  color: var(--text-secondary);
  margin-bottom: .7rem;
  line-height: 1.5;
}
.footer-contact-item i {
  color: var(--primary);
  margin-top: .15rem;
  flex-shrink: 0;
}
.footer-bottom {
  margin-top: 3rem;
  padding: 1.25rem 0;
  border-top: 1px solid var(--border);
  font-size: .82rem;
  color: var(--text-muted);
  text-align: center;
}

/* ============================================================
   LOGIN MODAL
   ============================================================ */
.modal-custom {
  border-radius: var(--radius-lg) !important;
  overflow: hidden;
}
.modal-custom .modal-title {
  font-size: 1.35rem;
  font-weight: 700;
  letter-spacing: -.01em;
}
.form-label-custom {
  display: block;
  font-size: .85rem;
  font-weight: 500;
  color: var(--text-secondary);
  margin-bottom: .35rem;
}
.form-input-custom {
  width: 100%;
  background: var(--surface-alt);
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  padding: .55rem .85rem;
  font-size: .9rem;
  color: var(--text-primary);
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.form-input-custom:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(24,95,165,.1);
}
.btn-modal-close {
  flex: 1;
  padding: .5rem 0;
  font-size: .9rem;
  font-weight: 500;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-md);
  background: transparent;
  color: var(--text-secondary);
  transition: background .2s, border-color .2s;
}
.btn-modal-close:hover {
  background: var(--surface-alt);
  border-color: #ccc;
}
.btn-modal-submit {
  flex: 1;
  padding: .5rem 0;
  font-size: .9rem;
  font-weight: 600;
  border: none;
  border-radius: var(--radius-md);
  background: var(--primary);
  color: #fff;
  transition: background .2s;
}
.btn-modal-submit:hover { background: var(--primary-dark); }

/* ============================================================
   ANIMATIONS
   ============================================================ */
.animate-fade-up {
  opacity: 0;
  transform: translateY(20px);
  transition: opacity .5s ease, transform .5s ease;
}
.animate-fade-up.visible {
  opacity: 1;
  transform: translateY(0);
}
.delay-1 { transition-delay: .1s; }
.delay-2 { transition-delay: .2s; }
.delay-3 { transition-delay: .3s; }
.delay-4 { transition-delay: .4s; }

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width: 991.98px) {
  .hero-section { padding: 6rem 0 3rem; }
  .hero-stats   { gap: 1.5rem; }
}
@media (max-width: 575.98px) {
  .hero-stats { flex-wrap: wrap; gap: 1rem; }
  .flow-card  { padding: 1.1rem; }
}
</style>
@endpush

@section('content')

    {{-- Navbar Section --}}
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-landing fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#hero">
                <span class="brand-icon">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                Inventaris
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarContent"
                    aria-controls="navbarContent"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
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

                <div class="col-lg-6 text-center text-lg-start">
                    <div class="hero-badge animate-fade-up" data-aos="fade-up">
                        <i class="bi bi-stars"></i>
                        Inventory Management System
                    </div>

                    <h1 class="hero-title animate-fade-up delay-1" data-aos="fade-up" data-aos-delay="100">
                        Inventory Management of
                        <span id="typedText">SMK Wikrama</span><span class="typed-cursor">|</span>
                    </h1>

                    <p class="hero-subtitle animate-fade-up delay-2" data-aos="fade-up" data-aos-delay="200">
                        Management of incoming and outgoing items at SMK Wikrama Bogor. Sistem inventaris modern, cepat, dan mudah digunakan.
                    </p>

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
                        <a href="#flow" class="btn-outline-secondary-custom">
                            <i class="bi bi-play-circle"></i> Pelajari Lebih
                        </a>
                    </div>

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

            <div class="text-center" data-aos="fade-up">
                <span class="section-badge badge-green">
                    <i class="bi bi-diagram-3"></i> Alur Sistem
                </span>
                <h2 class="section-title">Our System Flow</h2>
                <p class="section-subtitle">
                    Alur kerja sistem inventaris yang terstruktur dan mudah dipahami untuk pengelolaan barang yang efisien.
                </p>
            </div>

            <div class="row g-4">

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

            <div class="text-center" data-aos="fade-up">
                <span class="section-badge badge-blue">
                    <i class="bi bi-lightning-charge"></i> Fitur Unggulan
                </span>
                <h2 class="section-title">Kenapa Memilih Sistem Kami?</h2>
                <p class="section-subtitle">
                    Fitur-fitur canggih untuk memudahkan pengelolaan inventaris di sekolah Anda.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <h5 class="feature-title">Keamanan Data</h5>
                            <p class="feature-desc">Data inventaris terlindungi dengan sistem autentikasi dan otorisasi yang aman.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-speedometer2"></i></div>
                        <div>
                            <h5 class="feature-title">Real-time Dashboard</h5>
                            <p class="feature-desc">Pantau kondisi inventaris secara real-time melalui dashboard yang informatif.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-phone"></i></div>
                        <div>
                            <h5 class="feature-title">Responsive Design</h5>
                            <p class="feature-desc">Akses sistem dari perangkat apapun — desktop, tablet, maupun smartphone.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <h5 class="feature-title">Laporan Otomatis</h5>
                            <p class="feature-desc">Generate laporan inventaris secara otomatis dalam berbagai format yang dibutuhkan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-people"></i></div>
                        <div>
                            <h5 class="feature-title">Multi-User Access</h5>
                            <p class="feature-desc">Mendukung banyak pengguna dengan role dan hak akses yang disesuaikan.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                        <div>
                            <h5 class="feature-title">Riwayat Aktivitas</h5>
                            <p class="feature-desc">Lacak setiap perubahan dan aktivitas pada data inventaris dengan log yang detail.</p>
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

                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <div class="footer-brand">
                        <span class="brand-icon"><i class="bi bi-box-seam-fill"></i></span>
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

                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <h6 class="footer-title">Resources</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Documentation</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Privacy Policy</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i> Terms of Service</a></li>
                    </ul>
                </div>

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
            <div class="modal-content border-0 shadow-sm modal-custom">
                <div class="modal-header border-0 justify-content-center pt-4 pb-0">
                    <h4 class="modal-title" id="loginModalLabel">Login</h4>
                </div>
                <div class="modal-body px-5 pt-3 pb-5">
                    <form action="{{ url('/login') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label-custom">Email</label>
                            <input type="email" class="form-input-custom" id="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label-custom">Password</label>
                            <input type="password" class="form-input-custom" id="password" name="password" placeholder="Password" required>
                        </div>
                        <div class="d-flex gap-2 mt-4">
                            <button type="button" class="btn btn-modal-close" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-modal-submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection