<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bali Explorer Tour — Explore the Wonders of Bali</title>
    <meta name="description"
        content="Discover the best Bali tour packages with professional guides, fair prices, and unforgettable experiences. Ubud, Nusa Penida, Kintamani, and more.">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <style>
        /* ============ RESET & BASE ============ */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F5F5F5;
            color: #374151;
            overflow-x: hidden;
        }

        /* ============ NAVBAR ============ */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 14px 0;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(249, 115, 22, 0.12);
            transition: all 0.3s ease;
            box-shadow: 0 2px 24px rgba(0, 0, 0, 0.06);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 32px rgba(0, 0, 0, 0.10);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.35);
            flex-shrink: 0;
        }

        .nav-logo-text {
            font-size: 1.35rem;
            font-weight: 800;
            color: #374151;
            letter-spacing: -0.5px;
        }

        .nav-logo-text span {
            color: #F97316;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #6B7280;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.25s;
        }

        .nav-links a:hover {
            color: #F97316;
            background: rgba(249, 115, 22, 0.08);
        }

        .nav-cta {
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: white !important;
            padding: 9px 22px !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35);
            transition: all 0.25s !important;
        }

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(249, 115, 22, 0.45) !important;
            background: rgba(249, 115, 22, 0.08) !important;
            /* reset override */
            background: linear-gradient(135deg, #FB923C, #F97316) !important;
            color: white !important;
        }

        .nav-hamburger {
            display: none;
            cursor: pointer;
            flex-direction: column;
            gap: 5px;
            padding: 6px;
        }

        .nav-hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: #374151;
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* ============ HERO ============ */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #fffbf7 0%, #fff7ed 40%, #fef3c7 100%);
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.12) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(234, 88, 12, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(249, 115, 22, 0.12);
            border: 1px solid rgba(249, 115, 22, 0.3);
            color: #EA580C;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 100px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .hero-badge::before {
            content: '✈️';
            font-size: 0.85rem;
        }

        .hero-title {
            font-size: clamp(2.4rem, 5vw, 4rem);
            font-weight: 900;
            color: #374151;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -1.5px;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, #F97316, #EA580C);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: #6B7280;
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 460px;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .btn-primary {
            padding: 14px 28px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.38);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(249, 115, 22, 0.48);
        }

        .btn-secondary {
            padding: 14px 28px;
            background: white;
            color: #374151;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            border: 2px solid #e5e7eb;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            border-color: #F97316;
            color: #F97316;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: left;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 900;
            color: #374151;
            letter-spacing: -1px;
            line-height: 1;
        }

        .stat-number span {
            color: #F97316;
        }

        .stat-label {
            font-size: 0.78rem;
            color: #6B7280;
            font-weight: 500;
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Hero Image Side */
        .hero-image-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-circle-outer {
            width: 420px;
            height: 420px;
            border-radius: 50%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-circle-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 2px dashed rgba(249, 115, 22, 0.25);
            animation: spin-ring 20s linear infinite;
        }

        @keyframes spin-ring {
            to {
                transform: rotate(360deg);
            }
        }

        .hero-circle-img {
            width: 340px;
            height: 340px;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid white;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .hero-rotating-text {
            position: absolute;
            inset: -5px;
            animation: spin-ring 18s linear infinite reverse;
        }

        .hero-rotating-text svg {
            width: 100%;
            height: 100%;
        }

        .hero-badge-float {
            position: absolute;
            background: white;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
            animation: float-badge 3s ease-in-out infinite;
        }

        @keyframes float-badge {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .badge-float-1 {
            bottom: 30px;
            left: -10px;
        }

        .badge-float-2 {
            top: 40px;
            right: -10px;
            animation-delay: 1.5s;
        }

        .badge-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* ============ SECTION COMMON ============ */
        .section {
            padding: 96px 0;
        }

        .section-alt {
            padding: 96px 0;
            background: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-tag {
            display: inline-block;
            background: rgba(249, 115, 22, 0.1);
            color: #EA580C;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 100px;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-title {
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            font-weight: 800;
            color: #374151;
            letter-spacing: -1px;
            line-height: 1.2;
            margin-bottom: 14px;
        }

        .section-title span {
            color: #F97316;
        }

        .section-subtitle {
            font-size: 1rem;
            color: #6B7280;
            line-height: 1.7;
            max-width: 560px;
        }

        .section-header {
            margin-bottom: 56px;
            text-align: center;
        }

        .section-header .section-subtitle {
            margin: 0 auto;
        }

        /* ============ KENAPA KAMI ============ */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 28px;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 36px 28px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.35s;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(to bottom, #F97316, #EA580C);
            border-radius: 4px 0 0 4px;
            opacity: 0;
            transition: opacity 0.35s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.10);
            border-color: rgba(249, 115, 22, 0.2);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.12), rgba(234, 88, 12, 0.08));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.7rem;
            transition: all 0.35s;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, #F97316, #EA580C);
            transform: scale(1.1) rotate(-5deg);
        }

        .feature-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 0.88rem;
            color: #6B7280;
            line-height: 1.65;
        }

        /* ============ GALLERY (FLIPBOOK) ============ */
        .gallery-section {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        }

        .gallery-section .section-title {
            color: white;
        }

        .gallery-section .section-tag {
            background: rgba(249, 115, 22, 0.2);
        }

        .gallery-section .section-subtitle {
            color: rgba(255, 255, 255, 0.6);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .flip-card {
            height: 270px;
            perspective: 1000px;
            cursor: pointer;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.7s cubic-bezier(0.4, 0.2, 0.2, 1);
            border-radius: 18px;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 18px;
            overflow: hidden;
        }

        .flip-card-front img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .flip-card-front-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.55) 0%, transparent 60%);
        }

        .flip-card-front-label {
            position: absolute;
            bottom: 16px;
            left: 16px;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }

        .flip-card-front-label span {
            display: block;
            font-size: 0.75rem;
            font-weight: 400;
            opacity: 0.8;
        }

        .flip-card-back {
            background: linear-gradient(135deg, #F97316, #EA580C);
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 28px;
            text-align: center;
        }

        .flip-card-back .flip-icon {
            font-size: 2.5rem;
            margin-bottom: 14px;
        }

        .flip-card-back h3 {
            color: white;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .flip-card-back p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.82rem;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .flip-card-back a {
            display: inline-block;
            background: white;
            color: #F97316;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.82rem;
            text-decoration: none;
            transition: all 0.25s;
        }

        .flip-card-back a:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        /* ============ TOUR PACKAGES ============ */
        /* ===== TOUR NOTE SECTION ===== */
        .tour-note-section {
            margin-top: 60px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(12px);
        }

        .tour-note-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .tour-note-icon {
            font-size: 2.2rem;
            display: block;
            margin-bottom: 8px;
        }

        .tour-note-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 10px;
        }

        .tour-note-desc {
            font-size: 0.92rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .tour-note-desc strong {
            color: #F97316;
            font-weight: 700;
        }

        .tour-note-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }

        .tour-note-col {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 28px;
        }

        .tour-note-col-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #F97316;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(249, 115, 22, 0.25);
        }

        .tour-note-list {
            list-style: none;
            padding: 0;
            margin: 0 0 8px 0;
        }

        .tour-note-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 0;
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.5;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .tour-note-list li:last-child {
            border-bottom: none;
        }

        .note-check,
        .note-pin {
            font-size: 0.9rem;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .tour-note-extra {
            margin-top: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .note-extra-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 0.85rem;
            line-height: 1.5;
        }

        .note-extra-icon {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .note-charge {
            background: rgba(249, 115, 22, 0.12);
            border: 1px solid rgba(249, 115, 22, 0.25);
            color: #fdba74;
        }

        .note-warning {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .tour-note-custom {
            margin-top: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px;
            background: rgba(34, 197, 94, 0.08);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 10px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.55;
        }

        .tour-note-custom strong {
            color: #F97316;
        }

        /* Responsive note section */
        @media (max-width: 768px) {
            .tour-note-section {
                padding: 24px 18px;
                margin-top: 40px;
            }

            .tour-note-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .tour-note-col {
                padding: 20px;
            }

            .tour-note-title {
                font-size: 1.25rem;
            }
        }

        .packages-section {
            background: #F5F5F5;
        }

        /* ===== TOUR SLIDER ===== */
        .tour-slider-wrap {
            position: relative;
        }

        .tour-slider {
            display: flex;
            gap: 22px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
            padding: 20px 10px 50px 10px;
            margin: -20px -10px 0 -10px;
            cursor: grab;
            scroll-behavior: smooth;
        }

        .tour-slider:active {
            cursor: grabbing;
        }

        .tour-slider::-webkit-scrollbar {
            height: 5px;
        }

        .tour-slider::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .tour-slider::-webkit-scrollbar-thumb {
            background: #F97316;
            border-radius: 10px;
        }

        .tour-card {
            flex: 0 0 calc((100% - 44px) / 3);
            height: 280px;
            scroll-snap-align: start;
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            border: 1px solid rgba(249, 115, 22, 0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(249, 115, 22, 0.15);
        }

        .tour-card-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            transition: transform 0.4s ease;
        }

        .tour-card:hover .tour-card-img {
            transform: scale(1.08);
        }

        .tour-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.2) 50%, rgba(0, 0, 0, 0.05) 100%);
            z-index: 1;
        }

        .tour-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 44px rgba(249, 115, 22, 0.32);
        }

        .tour-card-emoji {
            font-size: 2.8rem;
            line-height: 1;
            margin-bottom: 14px;
            display: block;
            position: relative;
            z-index: 1;
        }

        .tour-card-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 0.68rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 100px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            width: fit-content;
        }

        .tour-card-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: white;
            line-height: 1.35;
            position: relative;
            z-index: 1;
            margin-bottom: 14px;
        }

        .tour-btn {
            background: white;
            color: #F97316;
            padding: 8px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.25s;
            position: relative;
            z-index: 1;
            width: fit-content;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.12);
        }

        .tour-btn:hover {
            transform: scale(1.06);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
        }

        /* Slider nav buttons */
        .slider-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 28px;
        }

        .slider-btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 2px solid rgba(249, 115, 22, 0.3);
            background: white;
            color: #F97316;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
        }

        .slider-btn:hover {
            background: #F97316;
            color: white;
            border-color: #F97316;
            transform: scale(1.08);
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.35);
        }

        .slider-dots {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .slider-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(249, 115, 22, 0.25);
            transition: all 0.3s;
            cursor: pointer;
        }

        .slider-dot.active {
            width: 24px;
            border-radius: 4px;
            background: #F97316;
        }

        @media (max-width: 1024px) {
            .tour-card {
                flex: 0 0 calc((100% - 22px) / 2);
            }
        }

        @media (max-width: 600px) {
            .tour-card {
                flex: 0 0 85%;
            }
        }

        /* ============ PAYMENT SECTION ============ */
        .payment-section {
            background: white;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .payment-card {
            background: #F9FAFB;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            padding: 28px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100px;
            transition: all 0.3s;
            cursor: default;
        }

        .payment-card:hover {
            border-color: #F97316;
            box-shadow: 0 8px 24px rgba(249, 115, 22, 0.12);
            transform: translateY(-4px);
            background: white;
        }

        .payment-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .payment-logo svg,
        .payment-logo img {
            max-width: 100px;
            max-height: 44px;
        }

        /* VISA */
        .visa-text {
            font-family: 'Times New Roman', serif;
            font-size: 2rem;
            font-weight: 900;
            color: #1a1f71;
            font-style: italic;
            letter-spacing: -1px;
        }

        /* Mastercard */
        .mc-wrap {
            display: flex;
            align-items: center;
        }

        /* BCA */
        .bca-text {
            font-size: 1.3rem;
            font-weight: 900;
            color: #003d7a;
            letter-spacing: 1px;
        }

        /* BNI */
        .bni-text {
            font-size: 1.3rem;
            font-weight: 900;
            color: #ef7a00;
        }

        /* Mandiri */
        .mandiri-text {
            font-size: 1.1rem;
            font-weight: 800;
            color: #003087;
        }

        /* ATM Bersama */
        .atm-text {
            font-size: 0.85rem;
            font-weight: 900;
            color: #003d7a;
            text-align: center;
            line-height: 1.2;
        }

        /* ============ RESPONSIVE ============ */
        @media (max-width: 1024px) {
            .tour-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .payment-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }

            .hero-circle-outer {
                width: 280px;
                height: 280px;
            }

            .hero-circle-img {
                width: 230px;
                height: 230px;
            }

            .hero-image-wrap {
                order: -1;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-stats {
                justify-content: center;
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .tour-grid {
                grid-template-columns: 1fr;
            }

            .payment-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                display: none;
            }

            .nav-hamburger {
                display: flex;
            }

            .nav-links.open {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                padding: 16px 24px 24px;
                border-top: 1px solid #f3f4f6;
                box-shadow: 0 16px 40px rgba(0, 0, 0, 0.10);
                gap: 4px;
            }

            .nav-links.open a {
                display: block;
                padding: 10px 14px;
            }
        }

        @media (max-width: 480px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .payment-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero-stats {
                flex-direction: column;
                align-items: center;
                gap: 16px;
            }
        }

        /* ============ ANIMATIONS ============ */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-up-delay-1 {
            transition-delay: 0.1s;
        }

        .fade-up-delay-2 {
            transition-delay: 0.2s;
        }

        .fade-up-delay-3 {
            transition-delay: 0.3s;
        }

        .fade-up-delay-4 {
            transition-delay: 0.4s;
        }

        /* Scroll top button */
        .scroll-top {
            position: fixed;
            bottom: 28px;
            right: 28px;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(249, 115, 22, 0.4);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s;
            z-index: 999;
            border: none;
        }

        .scroll-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(249, 115, 22, 0.5);
        }

        .scroll-top svg {
            color: white;
        }

        /* ============ CONTACT SECTION ============ */
        .contact-section {
            padding: 96px 0;
            background: #F5F5F5;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 48px;
            margin-top: 56px;
            align-items: start;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            box-shadow: 0 2px 16px rgba(55, 65, 81, 0.07);
            transition: transform 0.25s, box-shadow 0.25s;
        }

        .contact-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(249, 115, 22, 0.13);
        }

        .contact-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
        }

        .contact-card-title {
            font-size: 1rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 4px;
        }

        .contact-card-desc {
            font-size: 0.875rem;
            color: #6B7280;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .contact-link {
            font-size: 0.9rem;
            font-weight: 700;
            color: #F97316;
            text-decoration: none;
            transition: color 0.2s;
        }

        .contact-link:hover {
            color: #EA580C;
        }

        /* Form */
        .contact-form-wrap {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 4px 32px rgba(55, 65, 81, 0.09);
        }

        .contact-form-title {
            font-size: 1.7rem;
            font-weight: 800;
            color: #374151;
            margin-bottom: 6px;
        }

        .contact-form-sub {
            font-size: 0.875rem;
            color: #6B7280;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .contact-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #374151;
        }

        .form-input {
            width: 100%;
            background: #F5F5F5;
            border: 1.5px solid #e5e7eb;
            color: #374151;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            font-family: inherit;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.12);
        }

        .form-select {
            appearance: none;
            cursor: pointer;
        }

        .form-textarea {
            resize: none;
            min-height: 130px;
        }

        .contact-submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #F97316, #EA580C);
            color: white;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(249, 115, 22, 0.35);
            transition: all 0.25s;
            font-family: inherit;
        }

        .contact-submit-btn:hover {
            background: linear-gradient(135deg, #EA580C, #c2410c);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(249, 115, 22, 0.45);
        }

        @media (max-width: 900px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .contact-form-row {
                grid-template-columns: 1fr;
            }

            .contact-form-wrap {
                padding: 24px 18px;
            }
        }
    </style>
</head>

<body>

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#hero" class="nav-logo">
                <div class="nav-logo-icon" style="background: transparent; padding: 0;">
                    <img src="{{ asset('images/logo landing.png') }}" alt="Bali Explorer Tour Logo"
                        style="width: 100%; height: auto; border-radius: 50%;" />
                </div>
                <span class="nav-logo-text">Bali <span>Explorer Tour</span></span>
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#hero">Home</a></li>
                <li><a href="#kenapa-kami">Why Us</a></li>
                <li><a href="#galeri">Gallery</a></li>
                <li><a href="#paket-tour">Tour Packages</a></li>
                <li><a href="#kontak">Contact Us</a></li>
                <li><a href="https://wa.me/6281999909419" target="_blank" class="nav-cta">Contact Us</a></li>
            </ul>
            <div class="nav-hamburger" id="hamburger" onclick="toggleNav()">
                <span></span><span></span><span></span>
            </div>
        </div>
    </nav>

    <!-- ============ HERO ============ -->
    <section class="hero" id="hero">
        <div class="hero-container">
            <!-- Left: Copy -->
            <div>
                <div class="hero-badge">Best Tours in Bali</div>
                <h1 class="hero-title">
                    Explore the Wonders of<br>
                    <span class="gradient-text">BALI</span> with Us
                </h1>
                <p class="hero-subtitle">
                    Bali's tourist attractions are spread across nine regencies/cities, offering a mix of beaches,
                    culture, and nature. Badung is famous for its beaches (Kuta, Seminyak), Gianyar for its arts and
                    culture (Ubud, Tegalalang), Tabanan for its iconic temple (Tanah Lot), Klungkung for its island
                    tourism (Nusa Penida), and Bangli for its mountains and lakes (Kintamani), among other area.
                </p>
                <div class="hero-buttons">
                    <a href="#paket-tour" class="btn-primary">
                        🗺️ View Tour Packages
                    </a>
                    <a href="https://wa.me/6281999909419" target="_blank" class="btn-secondary">
                        💬 Contact Us
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">22<span>+</span></div>
                        <div class="stat-label">Tour Packages</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10<span>K+</span></div>
                        <div class="stat-label">Happy Travelers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">5<span>★</span></div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                </div>
            </div>

            <!-- Right: Circle Image -->
            <div class="hero-image-wrap">
                <div class="hero-circle-outer">
                    <div class="hero-circle-ring"></div>
                    <svg class="hero-rotating-text" viewBox="0 0 420 420" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <path id="circle-text-path"
                                d="M 210,210 m -165,0 a 165,165 0 1,1 330,0 a 165,165 0 1,1 -330,0" />
                        </defs>
                        <text fill="#F97316" font-size="13" font-weight="600" letter-spacing="6"
                            font-family="Inter, sans-serif" opacity="0.7">
                            <textPath href="#circle-text-path">✈ BALI TOURS ✦ EXPLORE BALI ✦ BALI ADVENTURE ✦ TOUR BALI
                                ✦ </textPath>
                        </text>
                    </svg>
                    <img src="{{ asset('images/gallery_beach.png') }}" alt="Bali Beach" class="hero-circle-img">
                </div>
                <!-- Floating badges -->
                <div class="hero-badge-float badge-float-1">
                    <div class="badge-dot" style="background:#22c55e;"></div>
                    <div>
                        <div style="font-size:0.72rem; color:#6B7280; font-weight:500;">Scheduled</div>
                        <div style="font-size:0.82rem; color:#374151; font-weight:700;">Today's Tour ✓</div>
                    </div>
                </div>
                <div class="hero-badge-float badge-float-2">
                    <span style="font-size:1.1rem;">⭐</span>
                    <div>
                        <div style="font-size:0.72rem; color:#6B7280; font-weight:500;">Traveler Rating</div>
                        <div style="font-size:0.82rem; color:#374151; font-weight:700;">4.9 / 5.0</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ KENAPA MEMILIH KAMI ============ -->
    <section class="section-alt" id="kenapa-kami">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">🌟 Why Choose Us</div>
                <h2 class="section-title">Why Choose <span>Bali Explorer Tour</span>?</h2>
                <p class="section-subtitle">We are committed to delivering the best Bali travel experience with
                    top-tier service for every trip.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card fade-up">
                    <div class="feature-icon">🎓</div>
                    <h3>Professional Guides</h3>
                    <p>Our dedicated guides are officially certified, multilingual, and deeply knowledgeable about
                        Bali's culture and destinations.</p>
                </div>
                <div class="feature-card fade-up fade-up-delay-1">
                    <div class="feature-icon">💰</div>
                    <h3>Affordable Prices</h3>
                    <p>We offer the best prices without compromising quality. Full transparency with no hidden fees.</p>
                </div>
                <div class="feature-card fade-up fade-up-delay-2">
                    <div class="feature-icon">🕐</div>
                    <h3>24/7 Support</h3>
                    <p>Our team is always ready to help anytime. Reach us on WhatsApp for questions, bookings, and
                        urgent support.</p>
                </div>
                <div class="feature-card fade-up fade-up-delay-3">
                    <div class="feature-icon">🚗</div>
                    <h3>Comfortable Fleet</h3>
                    <p>Well-maintained air-conditioned vehicles and experienced drivers ensure a safe, comfortable, and
                        enjoyable journey.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ GALLERY SECTION ============ -->
    <section class="section gallery-section" id="galeri">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">📸 Destination Gallery</div>
                <h2 class="section-title" style="color:white;">The Beauty of <span>Bali</span> Awaits</h2>
                <p class="section-subtitle" style="color:rgba(255,255,255,0.6);">Each regency has its own unique
                    characteristics, from the bustling south to the serenity of the north and east.</p>
            </div>
            <div class="gallery-grid">
                <!-- Card 1 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_beach.png') }}" alt="Badung Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Badung Regency
                                <span>🏖️ Popular Tourist Center</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Badung Highlights</h3>
                            <p>Beaches: Kuta, Pandawa, Nusa Dua, Jimbaran, Legian, Seminyak, Canggu, Balangan,
                                Melasti; plus Uluwatu Temple (Kecak), GWK, and Tanjung Benoa watersports.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Badung%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_ubud.png') }}" alt="Gianyar Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Gianyar Regency
                                <span>🎨 Cultural & Arts Center</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Gianyar Highlights</h3>
                            <p>Ubud Monkey Forest, Tegalalang, Campuhan Ridge Walk; Tirta Empul, Goa Gajah, Beji
                                Guwang Hidden Canyon, Tegenungan, Bali Safari, and Sukawati Art Market.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Gianyar%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_tanahlot.png') }}" alt="Tabanan Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Tabanan Regency
                                <span>🛕 Temples & Nature</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Tabanan Highlights</h3>
                            <p>Tanah Lot Temple, Ulun Danu Beratan Temple, Jatiluwih Rice Terrace, Bali Botanical
                                Gardens (Bedugul), and Banyumala Waterfall.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Tabanan%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_nusapenida.png') }}" alt="Klungkung Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Klungkung Regency
                                <span>🏝️ Islands & Heritage</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Klungkung Highlights</h3>
                            <p>Nusa Penida: Kelingking, Angel's Billabong, Broken Beach, Atuh, Crystal Bay; Nusa
                                Lembongan: Devil's Tears and Dream Beach; mainland: Kerta Gosa.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Klungkung%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 5 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_kintamani.png') }}" alt="Bangli Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Bangli Regency
                                <span>🌋 Mountain Escape</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Bangli Highlights</h3>
                            <p>Kintamani with Mount Batur, Lake Batur, and Pinggan Village; plus Penglipuran Village
                                and Tukad Cepung Waterfall.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Bangli%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 6 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_tanahlot.png') }}" alt="Karangasem Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Karangasem Regency
                                <span>⛩️ East Bali Heritage</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Karangasem Highlights</h3>
                            <p>Lempuyang (Gates of Heaven), Besakih Temple, Tirta Gangga, Ujung Sukasada Park, and
                                Tenganan Village (Bali Aga).</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Karangasem%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 7 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_rafting.png') }}" alt="Buleleng Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Buleleng Regency
                                <span>💦 North Bali Nature</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Buleleng Highlights</h3>
                            <p>Sekumpul, Gitgit, Munduk, and Aling-Aling waterfalls; Lovina Beach dolphin tours; and
                                Menjangan Island snorkeling.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Buleleng%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 8 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_beach.png') }}" alt="Jembrana Regency">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Jembrana Regency
                                <span>🌿 West Bali Escape</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Jembrana Highlights</h3>
                            <p>West Bali National Park (Menjangan area), Medewi Beach, and local cultural landmark
                                Bunut Bolong.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Jembrana%20Regency%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
                <!-- Card 9 -->
                <div class="flip-card">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <img src="{{ asset('images/gallery_beach.png') }}" alt="Denpasar City">
                            <div class="flip-card-front-overlay"></div>
                            <div class="flip-card-front-label">
                                Denpasar City
                                <span>🏙️ City & Coast Blend</span>
                            </div>
                        </div>
                        <div class="flip-card-back">
                            <h3>Denpasar Highlights</h3>
                            <p>Sanur Beach, Bali Museum, Bajra Sandhi Monument, Sindhu Market, Serangan Island, and
                                Mangrove Boulevard.</p>
                            <a href="https://wa.me/6281234567890?text=Hi,%20I%20am%20interested%20in%20Denpasar%20City%20tour%20highlights"
                                target="_blank">Inquire Now →</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ IMPORTANT NOTE ============ -->
            <div class="tour-note-section fade-up">
                <div class="tour-note-header">
                    <span class="tour-note-icon">📋</span>
                    <h3 class="tour-note-title">Important Note</h3>
                    <p class="tour-note-desc">Apart from the Nusa Penida Tour, cost mentions are calculated <strong>per
                            car</strong> (not per person), already included:</p>
                </div>
                <div class="tour-note-grid">
                    <!-- Left Column: Inclusions -->
                    <div class="tour-note-col">
                        <h4 class="tour-note-col-title">✅ What's Included</h4>
                        <ul class="tour-note-list included">
                            <li><span class="note-check">✅</span> Private car with air conditioning and clean</li>
                            <li><span class="note-check">✅</span> English speaking driver</li>
                            <li><span class="note-check">✅</span> Fuel</li>
                            <li><span class="note-check">✅</span> Parking free</li>
                            <li><span class="note-check">✅</span> Toll free</li>
                        </ul>
                        <div class="tour-note-extra">
                            <div class="note-extra-item note-charge">
                                <span class="note-extra-icon">💰</span>
                                <span>100k additional charge / car from cost mentions</span>
                            </div>
                            <div class="note-extra-item note-warning">
                                <span class="note-extra-icon">🚫</span>
                                <span>Customers pay the entrance fee themselves, at the ticket location</span>
                            </div>
                        </div>
                        <div class="tour-note-custom">
                            <span class="note-check">✅</span>
                            <span>Apart from those listed here, you can also book a <strong>CUSTOMIZED</strong> tour
                                based on your expectations. We will help to build your best itinerary.</span>
                        </div>
                    </div>
                    <!-- Right Column: Services & Advantages -->
                    <div class="tour-note-col">
                        <h4 class="tour-note-col-title">✅ Our Service</h4>
                        <ul class="tour-note-list service">
                            <li><span class="note-pin">📍</span> Airport / Hotel Transfer</li>
                            <li><span class="note-pin">📍</span> Day Tour</li>
                            <li><span class="note-pin">📍</span> Activity Organizer</li>
                        </ul>
                        <h4 class="tour-note-col-title" style="margin-top: 28px;">🏆 Superiority of Us</h4>
                        <ul class="tour-note-list advantage">
                            <li><span class="note-pin">📌</span> Free consultation and itinerary</li>
                            <li><span class="note-pin">📌</span> Booking deposit</li>
                            <li><span class="note-pin">📌</span> Clean, air-conditioned car, safe and comfortable,
                                Mineral water</li>
                            <li><span class="note-pin">📌</span> English speaking driver, honest, experienced</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ============ PAKET TOUR ============ -->
    <section class="section packages-section" id="paket-tour">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">🗺️ Tour Packages</div>
                <h2 class="section-title">Choose Your <span>Tour</span> Package</h2>
                <p class="section-subtitle">22 best Bali tour packages are available. Slide right to see more
                    options.</p>
            </div>
            <div class="tour-slider-wrap">
                <div class="tour-slider" id="tourSlider">
                    @php
                        $tours = [
                            ['name' => 'Ubud & Kecak Uluwatu Tour', 'category' => 'Private Tour', 'image' => 'ubud-uluwatu.jpg'],
                            ['name' => 'Trekking Beji Guwang Hidden Canyon Bali', 'category' => 'Adventure', 'image' => 'hidden-canyon.jpg'],
                            ['name' => 'Tirta Empul & Ubud Tour', 'category' => 'Culture', 'image' => 'tirta-empul.jpg'],
                            ['name' => 'Telagawaja Rafting, Spa & Jimbaran Seafood', 'category' => 'Complete Package', 'image' => 'telagawaja-rafting.jpg'],
                            ['name' => 'Tari Barong & Kintamani Tour', 'category' => 'Arts & Nature', 'image' => 'barong-kintamani.jpg'],
                            ['name' => 'Romantic Tour', 'category' => 'Romantic', 'image' => 'romantic-tour.jpg'],
                            ['name' => 'One Day Nusa Penida Tour', 'category' => 'Island Hop', 'image' => 'one-day-nusa-penida.jpg'],
                            ['name' => 'Nusa Penida Tour', 'category' => 'Island Hop', 'image' => 'nusa-penida.jpg'],
                            ['name' => 'Nusa Penida Eastside Tour', 'category' => 'Island Hop', 'image' => 'nusa-penida-east.jpg'],
                            ['name' => 'Nusa Lembongan Tour', 'category' => 'Island Hop', 'image' => 'nusa-lembongan.jpg'],
                            ['name' => 'Nusa Lembongan & Penida Snorkeling Trip', 'category' => 'Snorkeling', 'image' => 'lembongan-snorkeling.jpg'],
                            ['name' => 'Nusa Lembongan Fullday Activities', 'category' => 'Full Day', 'image' => 'lembongan-fullday.jpg'],
                            ['name' => 'Nusa Dua & Uluwatu Tour', 'category' => 'Private Tour', 'image' => 'nusa-dua-uluwatu.jpg'],
                            ['name' => 'Menjangan Snorkeling', 'category' => 'Snorkeling', 'image' => 'menjangan-snorkeling.jpg'],
                            ['name' => 'Manta Snorkeling & Nusa Lembongan Tour', 'category' => 'Snorkeling', 'image' => 'manta-snorkeling.jpg'],
                            ['name' => 'Lovina Dolphin Tour & Menjangan Snorkeling', 'category' => 'Complete Package', 'image' => 'lovina-dolphin.jpg'],
                            ['name' => 'Kura Kura Bus', 'category' => 'Transport', 'image' => 'kura-kura-bus.jpg'],
                            ['name' => 'Desa Trunyan & Penglipuran Tour', 'category' => 'Culture', 'image' => 'trunyan-penglipuran.jpg'],
                            ['name' => 'Bedugul & Tanah Lot Tour', 'category' => 'Nature & Culture', 'image' => 'bedugul-tanahlot.jpg'],
                            ['name' => 'Batur Hotsprings & Ubud Tour', 'category' => 'Relaxation', 'image' => 'batur-hotsprings.jpg'],
                            ['name' => 'Bali Instagram Tour', 'category' => 'Instagram', 'image' => 'bali-instagram.jpg'],
                            ['name' => 'Ayung Rafting & Jimbaran Seafood', 'category' => 'Adventure', 'image' => 'ayung-rafting.jpg'],
                        ];
                    @endphp
                    @foreach($tours as $tour)
                        <div class="tour-card">
                            <img src="{{ asset('paket/' . $tour['image']) }}" alt="{{ $tour['name'] }}"
                                class="tour-card-img" loading="lazy">
                            <div class="tour-card-badge">{{ $tour['category'] }}</div>
                            <div class="tour-card-title">{{ $tour['name'] }}</div>
                            <a href="https://wa.me/6281999909419?text=Hi%20Bali%20Explorer%20Tour!%20I%20am%20interested%20in%20the%20{{ urlencode($tour['name']) }}%20package"
                                target="_blank" class="tour-btn">
                                Book Now
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>
                <!-- Navigation -->
                <div class="slider-nav">
                    <button class="slider-btn" id="tourPrev" onclick="slideLeft()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>
                    <div class="slider-dots" id="tourDots"></div>
                    <button class="slider-btn" id="tourNext" onclick="slideRight()">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ PAYMENT SECTION ============ -->
    <section class="section payment-section" id="pembayaran">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">💳 Payment</div>
                <h2 class="section-title"><span>Payment</span> Methods</h2>
                <p class="section-subtitle">We support various payment methods for your convenience. Secure, fast, and
                    trusted.</p>
            </div>
            <div class="payment-grid">
                <!-- VISA -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 100 32" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100" height="32" rx="4" fill="#1a1f71" />
                            <text x="50" y="24" font-family="Times New Roman, serif" font-size="26" font-weight="900"
                                font-style="italic" fill="white" text-anchor="middle">VISA</text>
                        </svg>
                    </div>
                </div>
                <!-- Mastercard -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 100 60" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="37" cy="30" r="22" fill="#EB001B" />
                            <circle cx="63" cy="30" r="22" fill="#F79E1B" />
                            <path d="M50 12.5 A22 22 0 0 1 50 47.5 A22 22 0 0 1 50 12.5" fill="#FF5F00" />
                            <text x="50" y="56" font-family="Arial, sans-serif" font-size="7" font-weight="700"
                                fill="#374151" text-anchor="middle">mastercard</text>
                        </svg>
                    </div>
                </div>
                <!-- American Express -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 120 48" xmlns="http://www.w3.org/2000/svg">
                            <rect width="120" height="48" rx="4" fill="#2E77BC" />
                            <text x="60" y="20" font-family="Arial, sans-serif" font-size="11" font-weight="900"
                                fill="white" text-anchor="middle">AMERICAN</text>
                            <text x="60" y="36" font-family="Arial, sans-serif" font-size="11" font-weight="900"
                                fill="white" text-anchor="middle">EXPRESS</text>
                        </svg>
                    </div>
                </div>
                <!-- JCB -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 80 48" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="0" width="28" height="48" rx="4" fill="#003087" />
                            <rect x="26" y="0" width="28" height="48" fill="#CC0000" />
                            <rect x="52" y="0" width="28" height="48" rx="4" fill="#007B40" />
                            <text x="40" y="31" font-family="Arial, sans-serif" font-size="20" font-weight="900"
                                fill="white" text-anchor="middle">JCB</text>
                        </svg>
                    </div>
                </div>
                <!-- BCA -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 120 44" xmlns="http://www.w3.org/2000/svg">
                            <text x="15" y="33" font-family="Arial, sans-serif" font-size="28" font-weight="900"
                                fill="#003d7a">BCA</text>
                            <text x="96" y="33" font-family="Arial, sans-serif" font-size="9" fill="#003d7a">®</text>
                        </svg>
                    </div>
                </div>
                <!-- Mandiri -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 140 44" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 28 Q30 8 50 28 Q70 48 90 28" stroke="#f0a500" stroke-width="5" fill="none"
                                stroke-linecap="round" />
                            <text x="5" y="42" font-family="Arial, sans-serif" font-size="14" font-weight="800"
                                fill="#003087">mandiri</text>
                        </svg>
                    </div>
                </div>
                <!-- BNI -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 100 44" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="5" width="42" height="34" rx="3" fill="#ef7a00" />
                            <text x="21" y="27" font-family="Arial, sans-serif" font-size="16" font-weight="900"
                                fill="white" text-anchor="middle">BNI</text>
                            <text x="60" y="30" font-family="Arial, sans-serif" font-size="10" font-weight="700"
                                fill="#374151">46</text>
                        </svg>
                    </div>
                </div>
                <!-- ATM Network -->
                <div class="payment-card">
                    <div class="payment-logo">
                        <svg viewBox="0 0 130 44" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0" y="2" width="130" height="40" rx="4" fill="#003d7a" />
                            <text x="65" y="17" font-family="Arial, sans-serif" font-size="11" font-weight="900"
                                fill="white" text-anchor="middle">ATM</text>
                            <text x="65" y="33" font-family="Arial, sans-serif" font-size="10" font-weight="700"
                                fill="white" text-anchor="middle">BERSAMA</text>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ CONTACT US SECTION ============ -->
    <section class="contact-section" id="kontak">
        <div class="container">
            <div class="section-header">
                <div class="section-tag">&#128222; Contact Us</div>
                <h2 class="section-title">Have Questions? <span>We're Ready!</span></h2>
                <p class="section-subtitle">Our team is always ready to help you plan your dream Bali vacation.
                    Contact us through one of the channels below.</p>
            </div>

            <div class="contact-grid">
                <!-- Left: Info Cards -->
                <div class="contact-info">
                    <!-- Phone / WhatsApp -->
                    <div class="contact-card fade-up">
                        <div class="contact-icon" style="background: linear-gradient(135deg,#25D366,#128C7E);">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="26"
                                height="26">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                <path
                                    d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.655 1.438 5.168L2 22l4.832-1.438A9.955 9.955 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.72 0-3.329-.463-4.714-1.271l-.337-.2-3.493 1.038 1.038-3.493-.2-.337A7.967 7.967 0 0 1 4 12c0-4.418 3.582-8 8-8s8 3.582 8 8-3.582 8-8 8z" />
                            </svg>
                        </div>
                        <div>
                            <gen class="contact-card-title">WhatsApp &amp; Phone</h3>
                                <p class="contact-card-desc">Fast response! Our team is ready to reply to your questions
                                    quickly.
                                </p>
                                <a href="https://wa.me/6281999909419" target="_blank" class="contact-link">+62
                                    819-9990-9419</a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-card fade-up fade-up-delay-1">
                        <div class="contact-icon" style="background: linear-gradient(135deg,#F97316,#EA580C);">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24"
                                height="24">
                                <path
                                    d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="contact-card-title">Email</h3>
                            <p class="contact-card-desc">For corporate partnerships or detailed inquiries, send us an
                                email.</p>
                            <a href="mailto:gustbali8@gmail.com" class="contact-link">gustbali8@gmail.com</a>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="contact-card fade-up fade-up-delay-2">
                        <div class="contact-icon" style="background: linear-gradient(135deg,#6366f1,#4f46e5);">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24"
                                height="24">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="contact-card-title">Office Location</h3>
                            <p class="contact-card-desc">Jl. Sunset Road No. 88, Seminyak,<br>Kuta District, Badung
                                Regency,
                                Bali 80361</p>
                            <a href="https://maps.google.com/?q=Seminyak+Bali" target="_blank" class="contact-link">View
                                on Google Maps &#8594;</a>
                        </div>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div class="contact-form-wrap fade-up fade-up-delay-2">
                    <h2 class="contact-form-title">Send a Direct Message</h2>
                    <p class="contact-form-sub">Fill out the form below. After clicking Send, your message will open
                        directly in our WhatsApp.</p>

                    <form id="contact-form" onsubmit="sendToWhatsApp(event)" class="contact-form">
                        <div class="contact-form-row">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" id="wa-nama" placeholder="John Doe" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">WhatsApp Number</label>
                                <input type="text" id="wa-nomor" placeholder="+62 812..." required class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Subject</label>
                            <select id="wa-subjek" class="form-input form-select">
                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Package &amp; Pricing Information">Package &amp; Pricing Information
                                </option>
                                <option value="Booking Tour">Booking Tour</option>
                                <option value="Partnership / Vendor">Partnership / Vendor</option>
                                <option value="Complaint &amp; Feedback">Complaint &amp; Feedback</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Your Message</label>
                            <textarea id="wa-pesan" rows="5" placeholder="Write your message in detail..." required
                                class="form-input form-textarea"></textarea>
                        </div>

                        <button type="submit" class="contact-submit-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20"
                                height="20">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                <path
                                    d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.655 1.438 5.168L2 22l4.832-1.438A9.955 9.955 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.72 0-3.329-.463-4.714-1.271l-.337-.2-3.493 1.038 1.038-3.493-.2-.337A7.967 7.967 0 0 1 4 12c0-4.418 3.582-8 8-8s8 3.582 8 8-3.582 8-8 8z" />
                            </svg>
                            Send via WhatsApp
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <!-- ============ FOOTER ============ -->
    @include('partials.footer')

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6281999909419" target="_blank" rel="noopener noreferrer" id="floatingWA"
        style="position:fixed;bottom:96px;right:28px;z-index:999;width:56px;height:56px;background:#25D366;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(37,211,102,0.45);transition:all 0.3s;text-decoration:none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="28" height="28">
            <path
                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
            <path
                d="M12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.655 1.438 5.168L2 22l4.832-1.438A9.955 9.955 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.72 0-3.329-.463-4.714-1.271l-.337-.2-3.493 1.038 1.038-3.493-.2-.337A7.967 7.967 0 0 1 4 12c0-4.418 3.582-8 8-8s8 3.582 8 8-3.582 8-8 8z" />
        </svg>
        <span id="floatingWATooltip"
            style="position:absolute;right:calc(100% + 12px);top:50%;transform:translateY(-50%);background:white;color:#2D2D2D;font-size:0.82rem;font-weight:600;padding:7px 14px;border-radius:10px;box-shadow:0 4px 16px rgba(0,0,0,0.12);white-space:nowrap;opacity:0;transition:opacity 0.25s;pointer-events:none;">Chat
            with Admin! 🌴<span
                style="position:absolute;right:-6px;top:50%;transform:translateY(-50%) rotate(45deg);width:10px;height:10px;background:white;"></span></span>
    </a>

    <!-- Scroll to top -->
    <button class="scroll-top" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    </button>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                navbar.classList.add('scrolled');
                scrollTopBtn.classList.add('show');
            } else {
                navbar.classList.remove('scrolled');
                scrollTopBtn.classList.remove('show');
            }
        });

        // Mobile nav toggle
        function toggleNav() {
            document.getElementById('navLinks').classList.toggle('open');
        }

        // Fade-up on scroll (IntersectionObserver)
        const fadeEls = document.querySelectorAll('.fade-up');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });
        fadeEls.forEach(el => observer.observe(el));

        // ===== TOUR SLIDER =====
        const slider = document.getElementById('tourSlider');
        const dotsContainer = document.getElementById('tourDots');

        // Build dots (one per visible group of 3 cards)
        const CARDS_PER_PAGE = 3;
        const totalCards = slider ? slider.querySelectorAll('.tour-card').length : 0;
        const totalPages = slider ? Math.ceil(totalCards / CARDS_PER_PAGE) : 0;
        let currentPage = 0;

        function buildDots() {
            if (!dotsContainer) return;
            dotsContainer.innerHTML = '';
            for (let i = 0; i < totalPages; i++) {
                const dot = document.createElement('div');
                dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
                dot.addEventListener('click', () => goToPage(i));
                dotsContainer.appendChild(dot);
            }
        }

        function updateDots() {
            if (!dotsContainer) return;
            dotsContainer.querySelectorAll('.slider-dot').forEach((d, i) => {
                d.classList.toggle('active', i === currentPage);
            });
        }

        function goToPage(page) {
            if (!slider) return;
            const cardWidth = slider.querySelector('.tour-card').offsetWidth + 22; // 22 = gap
            const scrollAmount = page * cardWidth * CARDS_PER_PAGE;
            slider.scrollTo({ left: scrollAmount, behavior: 'smooth' });
            currentPage = page;
            updateDots();
        }

        function slideRight() {
            if (!slider) return;
            const next = Math.min(currentPage + 1, totalPages - 1);
            goToPage(next);
        }

        function slideLeft() {
            if (!slider) return;
            const prev = Math.max(currentPage - 1, 0);
            goToPage(prev);
        }

        // Update active dot on scroll
        if (slider) {
            slider.addEventListener('scroll', () => {
                const cardWidth = slider.querySelector('.tour-card').offsetWidth + 22;
                const pageWidth = cardWidth * CARDS_PER_PAGE;
                const page = Math.round(slider.scrollLeft / pageWidth);
                if (page !== currentPage) {
                    currentPage = page;
                    updateDots();
                }
            });
        }

        // Mouse drag-to-scroll
        if (slider) {
            let isDown = false, startX, scrollLeft;
            slider.addEventListener('mousedown', e => {
                isDown = true;
                startX = e.pageX - slider.offsetLeft;
                scrollLeft = slider.scrollLeft;
            });
            slider.addEventListener('mouseleave', () => { isDown = false; });
            slider.addEventListener('mouseup', () => { isDown = false; });
            slider.addEventListener('mousemove', e => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - slider.offsetLeft;
                const walk = (x - startX) * 1.5;
                slider.scrollLeft = scrollLeft - walk;
            });
        }

        buildDots();

        // ===== SEND TO WHATSAPP =====
        function sendToWhatsApp(e) {
            e.preventDefault();
            const name = document.getElementById('wa-nama').value.trim();
            const phone = document.getElementById('wa-nomor').value.trim();
            const subject = document.getElementById('wa-subjek').value;
            const message = document.getElementById('wa-pesan').value.trim();
            const msg = `Hello Bali Explorer Tour! 👋\n\n` +
                `*Name:* ${name}\n` +
                `*Phone:* ${phone}\n` +
                `*Subject:* ${subject}\n\n` +
                `*Message:*\n${message}`;
            const waUrl = 'https://wa.me/6281999909419?text=' + encodeURIComponent(msg);
            window.open(waUrl, '_blank');
        }

        // ===== FLOATING WA TOOLTIP HOVER =====
        const floatWA = document.getElementById('floatingWA');
        const floatTooltip = document.getElementById('floatingWATooltip');
        if (floatWA && floatTooltip) {
            floatWA.addEventListener('mouseenter', () => { floatTooltip.style.opacity = '1'; });
            floatWA.addEventListener('mouseleave', () => { floatTooltip.style.opacity = '0'; });
        }
    </script>
</body>

</html>