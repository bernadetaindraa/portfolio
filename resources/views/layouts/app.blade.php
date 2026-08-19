<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portofolio Bernadeta')</title>

    {{-- Google Font - Montserrat & Playfair Display untuk aksen --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* --- TEMA WARNA BUMI (EARTH TONE) --- */
        :root {
            --putih-bersih: #FFFFFF;
            --putih-krem: #F9F8F6;
            --hijau-sage: #557A46;
            --hijau-gelap: #3A4D39;
            --coklat-hangat: #8C6A5D;
            --teks-utama: #2B2B2B;
            --teks-sekunder: #6C757D;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--putih-krem);
            color: var(--teks-utama);
        }

        section {
            padding: 100px 0;
        }

        /* --- MODERN NAVBAR (GLASSMORPHISM) --- */
        .navbar {
            background-color: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(10px); /* Efek blur/kaca modern */
            border-bottom: 1px solid rgba(85, 122, 70, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            color: var(--hijau-gelap) !important;
            letter-spacing: 1px;
        }

        .nav-link {
            color: var(--teks-utama) !important;
            font-weight: 500;
            margin: 0 5px;
            transition: color 0.3s ease;
            position: relative;
        }

        /* Efek garis bawah saat hover pada menu */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--hijau-sage);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: var(--hijau-sage) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* --- KOMPONEN LAINNYA --- */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background-color: var(--putih-krem);
        }

        .profile-img {
            width: 280px;
            height: 280px;
            object-fit: cover;
            border-radius: 50%;
            border: 6px solid var(--putih-bersih);
            box-shadow: 0 10px 30px rgba(140, 106, 93, 0.2); /* Bayangan bernuansa coklat */
        }

        .project-card {
            background: var(--putih-bersih);
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(85, 122, 70, 0.15); /* Bayangan hijau saat di-hover */
        }

        /* --- FOOTER --- */
        footer {
            background-color: var(--hijau-gelap);
            color: var(--putih-bersih);
            border-top: 4px solid var(--coklat-hangat); /* Aksen garis coklat di atas footer */
        }
        
        footer p {
            font-weight: 300;
            letter-spacing: 0.5px;
        }

        /* --- GAYA TOMBOL MODERN --- */
        .btn-sage {
            background-color: var(--hijau-sage);
            color: var(--putih-bersih);
            border: 2px solid var(--hijau-sage);
            box-shadow: 0 4px 15px rgba(85, 122, 70, 0.3);
            transition: all 0.3s ease;
        }

        .btn-sage:hover {
            background-color: var(--hijau-gelap);
            border-color: var(--hijau-gelap);
            color: var(--putih-bersih);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(58, 77, 57, 0.4);
        }

        .btn-outline-brown {
            background-color: transparent;
            color: var(--coklat-hangat);
            border: 2px solid var(--coklat-hangat);
            transition: all 0.3s ease;
        }

        .btn-outline-brown:hover {
            background-color: var(--coklat-hangat);
            color: var(--putih-bersih);
            transform: translateY(-3px);
        }

        .skill-card {
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 12px;
            padding: 16px;
            height: 100%;
            transition: 0.2s ease;
        }

        .skill-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .skill-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .skill-header h6 {
            margin: 0;
            font-weight: 700;
            color: var(--teks-utama);
        }

        .skill-icon {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(85, 122, 70, 0.1);
            color: var(--hijau-sage);
            border-radius: 9px;
            font-size: 16px;
        }

        .skill-tags,
        .soft-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .skill-tags span {
            padding: 4px 9px;
            border-radius: 50px;
            background: rgba(85, 122, 70, 0.07);
            color: var(--hijau-gelap);
            font-size: 0.75rem;
            font-weight: 500;
        }

        .soft-skills {
            justify-content: center;
        }

        .soft-skills span {
            padding: 5px 11px;
            border: 1px solid rgba(166, 120, 75, 0.5);
            border-radius: 50px;
            color: var(--coklat-hangat);
            font-size: 0.75rem;
        }

        .certificate-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 12px;
        }

        .certificate-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(166, 120, 75, 0.1);
            color: var(--coklat-hangat);
            border-radius: 9px;
        }

        .certificate-label {
            color: var(--coklat-hangat);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* ========================================
        PROJECT SECTION
        ======================================== */

        .projects-section {
            position: relative;
            overflow: hidden;
            padding: 80px 0;
            background:
                radial-gradient(
                    circle at 8% 15%,
                    rgba(85, 122, 70, 0.13),
                    transparent 28%
                ),
                radial-gradient(
                    circle at 92% 80%,
                    rgba(166, 120, 75, 0.12),
                    transparent 28%
                ),
                linear-gradient(
                    135deg,
                    #fdfcf8 0%,
                    #f7f5ec 50%,
                    #faf8f2 100%
                );
        }


        /* ABSTRACT BACKGROUND */

        .projects-section::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            top: -180px;
            right: -120px;
            border-radius: 50%;
            background: linear-gradient(
                135deg,
                rgba(85, 122, 70, 0.12),
                rgba(166, 120, 75, 0.06)
            );
            filter: blur(15px);
        }

        .projects-section::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            bottom: -150px;
            left: -100px;
            border-radius: 50%;
            background: linear-gradient(
                135deg,
                rgba(166, 120, 75, 0.1),
                rgba(85, 122, 70, 0.06)
            );
            filter: blur(12px);
        }


        /* ========================================
        HEADING
        ======================================== */

        .projects-heading {
            position: relative;
            z-index: 2;
            margin-bottom: 40px;
        }

        .projects-heading .section-label {
            margin-bottom: 6px;
            color: var(--hijau-sage);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .projects-heading h2 {
            margin-bottom: 8px;
            color: var(--hijau-gelap);
            font-weight: 800;
        }

        .projects-heading h2 span {
            color: var(--coklat-hangat);
        }

        .projects-heading p:last-child {
            margin-bottom: 0;
            color: var(--teks-sekunder);
            font-size: 0.9rem;
        }


        /* ========================================
        PROJECT CARD
        ======================================== */

        .project-card-modern {
            position: relative;
            z-index: 2;
            overflow: hidden;
            min-height: 100%;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(60, 70, 50, 0.06);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .project-card-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(60, 70, 50, 0.11);
        }


        /* ========================================
        PROJECT IMAGE
        ======================================== */

        .project-image-wrapper {
            position: relative;
            width: 100%;
            height: 165px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .project-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .project-card-modern:hover .project-image {
            transform: scale(1.05);
        }


        /* CATEGORY */

        .project-category {
            position: absolute;
            left: 11px;
            bottom: 11px;
            padding: 5px 9px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--hijau-gelap);
            font-size: 0.63rem;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }


        /* ========================================
        PROJECT CONTENT
        ======================================== */

        .project-content {
            padding: 16px;
        }


        /* PERIOD */

        .project-period {
            margin-bottom: 6px;
            color: var(--coklat-hangat);
            font-size: 0.7rem;
        }

        .project-period i {
            margin-right: 3px;
        }


        /* TITLE */

        .project-content h5 {
            margin-bottom: 7px;
            color: var(--teks-utama);
            font-size: 0.98rem;
            font-weight: 700;
            line-height: 1.35;
        }


        /* DESCRIPTION */

        .project-description {
            display: -webkit-box;
            overflow: hidden;
            margin-bottom: 12px;
            color: var(--teks-sekunder);
            font-size: 0.76rem;
            line-height: 1.55;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }


        /* ========================================
        TECHNOLOGIES
        ======================================== */

        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 14px;
        }

        .project-tech span {
            padding: 4px 8px;
            border-radius: 50px;
            background: rgba(85, 122, 70, 0.08);
            color: var(--hijau-gelap);
            font-size: 0.63rem;
            font-weight: 600;
        }


        /* ========================================
        BUTTONS
        ======================================== */

        .project-actions {
            display: flex;
            flex-wrap: nowrap;
            gap: 6px;
            width: 100%;
        }

        .project-btn {
            flex: 1 1 0;
            min-width: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 8px;
            border-radius: 8px;
            white-space: nowrap;
            text-decoration: none;
            font-size: 0.7rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }


        /* GITHUB */

        .project-btn.github {
            color: var(--coklat-hangat);
            border: 1px solid rgba(166, 120, 75, 0.45);
            background: transparent;
        }

        .project-btn.github:hover {
            color: #fff;
            background: var(--coklat-hangat);
        }


        /* DEMO */

        .project-btn.demo {
            color: #fff;
            background: var(--hijau-sage);
            border: 1px solid var(--hijau-sage);
        }

        .project-btn.demo:hover {
            background: var(--hijau-gelap);
            border-color: var(--hijau-gelap);
        }


        /* ========================================
        VIEW ALL
        ======================================== */

        .view-all-projects {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding-bottom: 3px;
            border-bottom: 1px solid var(--hijau-gelap);
            color: var(--hijau-gelap);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .view-all-projects:hover {
            color: var(--coklat-hangat);
            border-color: var(--coklat-hangat);
        }


        /* ========================================
        MOBILE
        ======================================== */

        @media (max-width: 575.98px) {

            .projects-section {
                padding: 65px 0;
            }

            .project-image-wrapper {
                height: 180px;
            }

            .projects-heading {
                margin-bottom: 30px;
            }

        }

        /* ============================= */
        /* EXPERIENCE */
        /* ============================= */

        .experience-section {
            position: relative;
            padding: 5rem 0;
            background: var(--putih-krem);
            overflow: hidden;
        }

        /* abstract background */
        .experience-section::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            background: linear-gradient(
                135deg,
                rgba(85, 122, 70, 0.10),
                rgba(181, 137, 100, 0.08)
            );
            border-radius: 50%;
            filter: blur(70px);
            top: 5%;
            right: -100px;
        }

        .experience-section::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: linear-gradient(
                135deg,
                rgba(181, 137, 100, 0.08),
                rgba(85, 122, 70, 0.08)
            );
            border-radius: 50%;
            filter: blur(70px);
            bottom: 5%;
            left: -100px;
        }

        .experience-section .container {
            position: relative;
            z-index: 2;
        }


        /* HEADING */

        .experience-heading {
            margin-bottom: 3.5rem;
        }

        .section-label {
            color: var(--hijau-sage);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
        }

        .experience-heading h2 {
            color: var(--hijau-gelap);
            font-weight: 700;
            margin-bottom: 0.7rem;
        }

        .experience-heading h2 span {
            color: var(--coklat-hangat);
        }

        .experience-heading p:last-child {
            color: var(--teks-sekunder);
            margin-bottom: 0;
        }


        /* GROUP */

        .experience-group {
            margin-bottom: 3.5rem;
        }

        .experience-group:last-child {
            margin-bottom: 0;
        }

        .experience-group-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1rem;
        }

        .experience-group-title i {
            color: var(--coklat-hangat);
            font-size: 1.1rem;
        }

        .experience-group-title h4 {
            margin: 0;
            color: var(--hijau-gelap);
            font-size: 1.15rem;
            font-weight: 700;
        }


        /* CARD */

        .experience-card {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            padding: 1.1rem 1.25rem;
            margin-bottom: 0.75rem;

            background: rgba(255, 255, 255, 0.72);
            border: 1px solid rgba(85, 122, 70, 0.10);
            border-radius: 16px;

            backdrop-filter: blur(10px);

            transition: all 0.25s ease;
        }

        .experience-card:hover {
            transform: translateY(-3px);
            border-color: rgba(85, 122, 70, 0.22);
            box-shadow: 0 10px 30px rgba(60, 70, 50, 0.08);
        }


        /* CONTENT */

        .experience-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            flex: 1;
        }

        .experience-type {
            display: inline-block;
            margin-bottom: 5px;

            color: var(--coklat-hangat);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .experience-card h5 {
            color: var(--teks-utama);
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .experience-card p {
            color: var(--teks-sekunder);
            font-size: 0.85rem;
            margin: 0;
        }

        .experience-date {
            flex-shrink: 0;

            padding: 6px 10px;
            border-radius: 8px;

            background: rgba(85, 122, 70, 0.08);
            color: var(--hijau-gelap);

            font-size: 0.72rem;
            font-weight: 600;
        }


        /* DETAIL BUTTON */

        .experience-detail-btn {
            flex-shrink: 0;

            border: none;
            background: transparent;

            color: var(--hijau-gelap);
            font-size: 0.78rem;
            font-weight: 600;

            padding: 6px 0;

            transition: all 0.2s ease;
        }

        .experience-detail-btn i {
            margin-left: 4px;
            font-size: 0.7rem;
        }

        .experience-detail-btn:hover {
            color: var(--coklat-hangat);
            transform: translateX(2px);
        }


        /* ============================= */
        /* MODAL */
        /* ============================= */

        .experience-modal {
            border: none;
            border-radius: 20px;
            overflow: hidden;

            background: var(--putih-bersih);

            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15);
        }

        .experience-modal .modal-header {
            border: none;
            padding: 1.5rem 1.5rem 0.75rem;
        }

        .experience-modal .modal-body {
            padding: 0.75rem 1.5rem 1.5rem;
        }

        .modal-label {
            display: block;

            color: var(--coklat-hangat);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.4px;

            margin-bottom: 5px;
        }

        .experience-modal .modal-title {
            color: var(--hijau-gelap);
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 3px;
        }

        .experience-modal .modal-header p {
            color: var(--teks-sekunder);
            font-size: 0.85rem;
        }

        .modal-date {
            display: inline-block;

            padding: 6px 10px;
            margin-bottom: 1rem;

            background: rgba(85, 122, 70, 0.08);
            border-radius: 8px;

            color: var(--hijau-gelap);
            font-size: 0.72rem;
            font-weight: 600;
        }

        .experience-modal ul {
            padding-left: 1.1rem;
            margin-bottom: 0;
        }

        .experience-modal li {
            color: var(--teks-sekunder);
            font-size: 0.88rem;
            line-height: 1.7;
            margin-bottom: 0.55rem;
        }

        .experience-modal li:last-child {
            margin-bottom: 0;
        }


        /* ============================= */
        /* RESPONSIVE */
        /* ============================= */

        @media (max-width: 768px) {

            .experience-section {
                padding: 4rem 0;
            }

            .experience-card {
                display: block;
                padding: 1rem;
            }

            .experience-main {
                display: block;
            }

            .experience-date {
                display: inline-block;
                margin-top: 10px;
            }

            .experience-detail-btn {
                margin-top: 10px;
            }

            .experience-group-title {
                margin-bottom: 0.8rem;
            }
        }

        /* --- STYLING SECTION KONTTAK (GEN-Z MODERN) --- */
        .contact-section {
            padding: 120px 0;
            background-color: var(--putih-krem);
            position: relative;
            overflow: hidden;
        }

        .contact-wrapper {
            background: var(--putih-bersih);
            border: 1px solid rgba(85, 122, 70, 0.15);
            border-radius: 16px;
            padding: 60px 40px;
            position: relative;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
        }

        /* Efek Cahaya / Glow Estetik */
        .contact-glow {
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.35;
        }

        .glow-sage {
            background-color: var(--hijau-sage);
            top: -50px;
            left: -50px;
        }

        .glow-brown {
            background-color: var(--coklat-hangat);
            bottom: -50px;
            right: -50px;
            opacity: 0.2;
        }

        /* Tipografi Kiri */
        .contact-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--hijau-sage);
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .contact-title {
            font-size: clamp(2.5rem, 4vw, 3.5rem);
            font-weight: 800;
            color: var(--teks-utama);
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .contact-title span {
            color: var(--coklat-hangat);
            font-style: italic;
        }

        .contact-description {
            color: var(--teks-sekunder);
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 35px;
            max-width: 450px;
        }

        /* Tombol Utama Kiri */
        .contact-main-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: var(--hijau-gelap);
            color: var(--putih-bersih);
            padding: 14px 28px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px; /* Kotak modern dengan sudut halus */
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 15px rgba(58, 77, 57, 0.2);
        }

        .contact-main-btn:hover {
            background-color: var(--hijau-sage);
            color: var(--putih-bersih);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(85, 122, 70, 0.3);
        }

        /* Kartu Informasi Kanan */
        .contact-info-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .contact-info-card {
            display: flex;
            align-items: center;
            gap: 18px;
            background-color: var(--putih-krem);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 18px 22px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .contact-info-card:hover {
            background-color: var(--putih-bersih);
            border-color: var(--hijau-sage);
            transform: translateX(6px);
            box-shadow: 0 6px 20px rgba(85, 122, 70, 0.1);
        }

        .static-card:hover {
            transform: none;
            border-color: rgba(0, 0, 0, 0.05);
        }

        .contact-info-icon {
            width: 45px;
            height: 45px;
            background-color: rgba(85, 122, 70, 0.1);
            color: var(--hijau-sage);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .contact-info-text {
            flex-grow: 1;
        }

        .contact-info-text span {
            display: block;
            font-size: 0.75rem;
            color: var(--teks-sekunder);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .contact-info-text strong {
            font-size: 0.95rem;
            color: var(--teks-utama);
            font-weight: 600;
        }

        .contact-arrow {
            color: var(--teks-sekunder);
            font-size: 1.1rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .contact-info-card:hover .contact-arrow {
            transform: translate(3px, -3px);
            color: var(--hijau-sage);
        }

        /* Bagian Bawah & Sosial Media */
        .contact-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            z-index: 1;
        }

        .contact-socials {
            display: flex;
            gap: 10px;
        }

        .contact-socials a {
            width: 40px;
            height: 40px;
            background-color: var(--putih-krem);
            color: var(--hijau-gelap);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .contact-socials a:hover {
            background-color: var(--coklat-hangat);
            color: var(--putih-bersih);
            border-color: var(--coklat-hangat);
            transform: translateY(-3px);
        }

        /* Responsif untuk Mobile */
        @media (max-width: 991px) {
            .contact-wrapper {
                padding: 40px 20px;
            }
            .contact-bottom {
                flex-direction: column;
                text-align: center;
            }
            .contact-socials {
                justify-content: center;
            }
        }

        /* --- STYLING HERO SECTION (GEN-Z MODERN & FLUID) --- */
        .hero-section {
            background-color: var(--putih-krem);
            overflow: hidden;
            padding-top: 40px;
            padding-bottom: 60px;
        }

        /* Efek Cahaya / Glow Belakang */
        .hero-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 1;
            opacity: 0.3;
        }

        .glow-sage-hero {
            background-color: var(--hijau-sage);
            top: 10%;
            left: -5%;
        }

        .glow-brown-hero {
            background-color: var(--coklat-hangat);
            bottom: 5%;
            right: -5%;
            opacity: 0.2;
        }

        /* Tipografi Nama & Gradient */
        .hero-name-title {
            font-size: clamp(2.5rem, 4.5vw, 4rem);
            line-height: 1.1;
            color: var(--teks-utama);
            font-weight: 800;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--hijau-gelap) 0%, var(--coklat-hangat) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            color: var(--coklat-hangat);
            font-weight: 600;
            font-size: 1.15rem;
        }

        .hero-desc {
            color: var(--teks-sekunder);
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 600px;
        }

        /* Indikator Titik Berdenyut (Live Badge) */
        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: var(--hijau-sage);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 rgba(85, 122, 70, 0.4);
            animation: pulse-animation 2s infinite;
        }

        @keyframes pulse-animation {
            0% {
                box-shadow: 0 0 0 0 rgba(85, 122, 70, 0.4);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(85, 122, 70, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(85, 122, 70, 0);
            }
        }

        /* Kartu Pendidikan Estetik */
        .education-badge-card {
            background: var(--putih-bersih);
            border: 1px solid rgba(85, 122, 70, 0.15);
            border-radius: 14px;
            max-width: 480px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .education-badge-card:hover {
            border-color: var(--hijau-sage);
            transform: translateY(-2px);
        }

        .education-icon-wrap {
            width: 42px;
            height: 42px;
            background-color: rgba(85, 122, 70, 0.1);
            color: var(--hijau-sage);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Tombol Modern Gen-Z (Non-Kaku) */
        .hero-btn-primary {
            background-color: var(--hijau-gelap);
            color: var(--putih-bersih);
            padding: 12px 26px;
            font-weight: 600;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 15px rgba(58, 77, 57, 0.2);
        }

        .hero-btn-primary:hover {
            background-color: var(--hijau-sage);
            color: var(--putih-bersih);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(85, 122, 70, 0.3);
        }

        .hero-btn-secondary {
            background-color: transparent;
            color: var(--teks-utama);
            border: 1.5px solid rgba(139, 111, 88, 0.3);
            padding: 12px 26px;
            font-weight: 600;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .hero-btn-secondary:hover {
            background-color: var(--coklat-hangat);
            color: var(--putih-bersih);
            border-color: var(--coklat-hangat);
            transform: translateY(-3px);
        }

        /* ========================================
        FOTO PROFIL — COMPACT & FULL IMAGE
        ======================================== */

        .hero-img-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: min(100%, 340px);
        }


        /* ABSTRACT BACKDROP */

        .img-backdrop-shape {
            position: absolute;

            inset: 8px;

            background: linear-gradient(
                135deg,
                var(--hijau-sage),
                var(--coklat-hangat)
            );

            border-radius: 40% 60% 55% 45% / 45% 40% 60% 55%;

            opacity: 0.3;

            filter: blur(18px);

            z-index: 1;

            animation: morphing 8s ease-in-out infinite alternate;
        }


        @keyframes morphing {

            0% {
                border-radius: 40% 60% 55% 45% / 45% 40% 60% 55%;
            }

            50% {
                border-radius: 55% 45% 40% 60% / 60% 35% 65% 40%;
            }

            100% {
                border-radius: 65% 35% 55% 45% / 40% 60% 40% 60%;
            }
        }


        /* FOTO */

        .profile-img-genz {
            position: relative;

            z-index: 2;

            display: block;

            width: 100%;
            max-width: 320px;

            height: auto;

            /*
            * Jangan gunakan aspect-ratio: 1/1
            * Jangan gunakan object-fit: cover
            * Supaya foto tidak terpotong.
            */

            object-fit: contain;

            border-radius: 20px;

            filter: drop-shadow(
                0 18px 30px rgba(0, 0, 0, 0.12)
            );

            animation: floating 4s ease-in-out infinite;
        }


        /* FLOATING */

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }


        /* TABLET */

        @media (max-width: 991px) {

            .hero-img-wrapper {
                width: min(100%, 300px);
            }

            .profile-img-genz {
                max-width: 280px;
            }
        }


        /* MOBILE */

        @media (max-width: 576px) {

            .hero-img-wrapper {
                width: min(100%, 250px);
            }

            .profile-img-genz {
                max-width: 240px;
            }

        }

        /* =========================
        SIMPLE MODERN NAVBAR
        ========================= */

        .navbar-simple {
            background: var(--putih-bersih);
            padding: 15px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        /* LOGO */

        .navbar-simple .navbar-brand {
            color: var(--hijau-gelap);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .navbar-simple .navbar-brand span {
            color: var(--coklat-hangat);
        }


        /* MENU */

        .navbar-simple .navbar-nav {
            gap: 8px;
        }

        .navbar-simple .nav-link {
            color: var(--teks-sekunder);
            font-size: 0.88rem;
            font-weight: 500;

            padding: 7px 11px !important;

            transition: all 0.2s ease;
        }

        .navbar-simple .nav-link:hover {
            color: var(--hijau-gelap);
        }


        /* ACTIVE */

        .navbar-simple .nav-link.active {
            color: var(--hijau-gelap);
            font-weight: 600;
        }


        /* MOBILE */

        .navbar-simple .navbar-toggler {
            color: var(--hijau-gelap);
            padding: 4px 6px;
        }

        .navbar-simple .navbar-toggler i {
            font-size: 1.4rem;
        }


        @media (max-width: 991px) {

            .navbar-simple {
                padding: 12px 0;
            }

            .navbar-simple .navbar-collapse {
                padding-top: 10px;
            }

            .navbar-simple .navbar-nav {
                gap: 0;
            }

            .navbar-simple .nav-link {
                padding: 9px 0 !important;
            }

        }
        .navbar-logo {
            height: 40px;
            width: auto;
            object-fit: contain;
        }

    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-simple fixed-top">
        <div class="container">

            {{-- Logo --}}
            <a class="navbar-brand" href="#beranda">
                <img 
                    src="{{ asset('images/logo.png') }}" 
                    alt="Bernadeta"
                    class="navbar-logo"
                >
            </a>

            {{-- Mobile Toggle --}}
            <button 
                class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <i class="bi bi-list"></i>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Keahlian</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#projects">Proyek</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#experience">Pengalaman</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    {{-- Konten Utama --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="text-center py-4">
        <p class="mb-0">
            © {{ date('Y') }} Bernadeta. Made with code & good vibes
        </p>
    </footer>

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>