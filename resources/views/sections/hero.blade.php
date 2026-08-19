{{-- HERO --}}
<section id="beranda" class="hero-section position-relative">
    
    {{-- DECORATIVE GLOW BACKGROUND --}}
    <div class="hero-glow glow-sage-hero"></div>
    <div class="hero-glow glow-brown-hero"></div>

    <div class="container position-relative z-2">
        <div class="row align-items-center min-vh-75 py-5">

            {{-- KONTEN UTAMA --}}
            <div class="col-lg-7">

                {{-- Badge / Label Estetik --}}
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background-color: rgba(85, 122, 70, 0.12); border: 1px solid rgba(85, 122, 70, 0.2);">
                    <span class="pulse-dot"></span>
                    <span class="fw-bold small" style="color: var(--hijau-gelap); letter-spacing: 1px;">AVAILABLE FOR HIRE</span>
                </div>

                <h1 class="hero-name-title fw-extrabold mb-3">
                    Bernadeta Hadiati<br>
                    <span class="gradient-text">Indra Hapsari</span>
                </h1>

                <h3 class="hero-subtitle mb-3">
                    Informatics Graduate & Creative Web Developer
                </h3>

                <p class="hero-desc mb-4">
                    Lulusan S1 Informatika yang menggabungkan logika koding dengan estetika digital. Berpengalaman membangun aplikasi web modern dan aktif mengelola komunikasi strategis.
                </p>

                {{-- PENDIDIKAN --}}
                <div class="education-card mb-4">
                    <div class="education-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                        <span class="education-label">Pendidikan</span>
                    </div>

                    <div class="education-info">
                        <h6>
                            S1 Informatika - Universitas Atma Jaya Yogyakarta
                        </h6>

                        <div class="education-meta">
                            <span>2022 – 2026</span>
                            <span>•</span>
                            <strong>IPK 3,73</strong>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL AKSI (Interaktif & Fluid) --}}
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#proyek" class="btn hero-btn-primary">
                        <span>Lihat Karya</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>

                    <a href="#kontak" class="btn hero-btn-secondary">
                        <span>Hubungi Saya</span>
                    </a>
                </div>

            </div>

            {{-- FOTO PROFIL (Dengan Frame Dekoratif Gen-Z) --}}
            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <div class="hero-img-wrapper">
                    <div class="img-backdrop-shape"></div>
                    <img
                        src="{{ asset('images/profile.jpg') }}"
                        alt="Foto Bernadeta Hadiati Indra Hapsari"
                        class="profile-img-genz"
                    >
                </div>
            </div>

        </div>
    </div>
</section>