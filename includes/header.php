<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tahsin Ahmmed | SQA Engineer</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-dark: #090a0f;
            --bg-card: #121318;
            --bg-card-hover: #181920;
            --text-main: #f4f4f5;
            /* Lightened text-muted globally for much better visibility */
            --text-muted: #b4b4c0; 
            --gold: #4a9eff;
            --gold-hover: #60a5fa;
            --border-color: rgba(255, 255, 255, 0.08);
            --pill-bg: rgba(74, 158, 255, 0.1);
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-muted);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        /* Force paragraphs and muted text to use the brighter grey */
        p, .text-muted, li {
            color: var(--text-muted) !important;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Playfair Display', serif;
            color: var(--text-main);
        }

        .text-gold {
            color: var(--gold) !important;
        }

        .bg-grid {
            position: relative;
        }
        
        .bg-grid::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: 
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: -1;
            pointer-events: none;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(9, 10, 15, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 600;
        }
        .nav-link {
            color: var(--text-muted) !important;
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--gold) !important;
        }
        
        /* Navbar Toggler - Hamburger Menu */
        .navbar-toggler {
            padding: 0.35rem 0.65rem !important;
            font-size: 1.25rem !important;
            align-items: center !important;
            justify-content: center !important;
            background-color: transparent !important;
            border: 1.5px solid var(--gold) !important;
            border-radius: 6px !important;
            transition: all 0.3s ease !important;
            outline: none !important;
            box-shadow: none !important;
            /* visibility controlled via media queries below */
        }
        
        .navbar-toggler:focus,
        .navbar-toggler:active,
        .navbar-toggler.collapsed {
            background-color: transparent !important;
            outline: none !important;
            box-shadow: none !important;
            border: 1.5px solid var(--gold) !important;
        }
        
        .navbar-toggler:hover {
            border-color: var(--gold-hover) !important;
            background-color: rgba(74, 158, 255, 0.1) !important;
        }
        
        .navbar-toggler i {
            color: var(--gold) !important;
            font-size: 1.2rem !important;
        }
        
        /* Navbar Collapse Menu */
        .navbar-collapse {
            margin-top: 0.5rem;
        }
        
        .navbar-nav {
            gap: 0;
        }
        
        .navbar-nav .nav-item {
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-nav .nav-item:last-child {
            border-bottom: none;
        }
        
        /* Ensure collapse works properly on mobile */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: rgba(9, 10, 15, 0.95);
                border-bottom: 1px solid var(--border-color);
                backdrop-filter: blur(10px);
                z-index: 1000;
            }
            
            .navbar-collapse.collapse {
                display: none !important;
            }
            
            .navbar-collapse.collapse.show {
                display: block !important;
            }
            
            .navbar-nav {
                flex-direction: column;
                padding: 0.5rem 0;
            }
            
            .nav-item {
                width: 100%;
                padding: 0;
            }
            
            .nav-link {
                padding: 0.75rem 1rem !important;
                display: block;
                border-bottom: 1px solid var(--border-color);
            }
            
            .nav-item:last-child .nav-link {
                border-bottom: none;
            }
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 80px;
        }
        .badge-custom {
            border: 1px solid var(--gold);
            color: var(--gold);
            background: transparent;
            font-weight: 500;
            letter-spacing: 1px;
            font-size: 0.75rem;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .hero-title {
            font-size: 4.5rem;
            line-height: 1.1;
            margin-top: 30px;
            margin-bottom: 25px;
        }
        .btn-gold {
            background-color: var(--gold);
            color: var(--bg-dark);
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 24px;
            transition: all 0.3s;
            border: 1px solid var(--gold);
        }
        .btn-gold:hover {
            background-color: var(--gold-hover);
            color: var(--bg-dark);
        }
        .btn-outline-custom {
            border: 1px solid var(--border-color);
            color: var(--text-main);
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 24px;
            transition: all 0.3s;
        }
        .btn-outline-custom:hover {
            border-color: var(--gold);
            color: var(--gold);
        }
        
        .social-links {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-start;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-main);
            font-size: 1.1rem;
            transition: all 0.3s;
            text-decoration: none;
            background-color: transparent;
        }
        
        .social-links a:hover {
            border-color: var(--gold);
            color: var(--gold);
            background-color: rgba(74, 158, 255, 0.1);
        }

        /* Abstract Shape */
        .hero-graphics {
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .circle-main {
            width: 300px;
            height: 300px;
            background: #111219;
            border-radius: 50%;
            border: 1px solid rgba(74, 158, 255, 0.3);
            position: relative;
            box-shadow: 0 0 50px rgba(0,0,0,0.5);
            overflow: hidden; /* Added to keep the image properly cropped inside the circle */
            transition: all 0.3s ease;
        }
        .circle-main:hover {
            transform: scale(1.08);
            box-shadow: 0 0 60px rgba(74, 158, 255, 0.4), 0 0 100px rgba(74, 158, 255, 0.2);
            border-color: rgba(74, 158, 255, 0.6);
        }
        .circle-main img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Prevents the image from squishing; it fills the space while maintaining aspect ratio */
        }
        .orbit {
            position: absolute;
            width: 450px;
            height: 450px;
            border: 1px dashed rgba(255,255,255,0.1);
            border-radius: 50%;
            animation: spin 30s linear infinite;
        }
        .dot {
            width: 8px;
            height: 8px;
            background: var(--gold);
            border-radius: 50%;
            position: absolute;
            top: 50%;
            left: -4px;
            box-shadow: 0 0 10px var(--gold);
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }

        /* Section Titles */
        .section-padding { padding: 50px 0; }
        .section-subtitle {
            color: var(--text-muted);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }
        .section-subtitle::before {
            content: '—';
            margin-right: 10px;
            color: var(--gold);
        }
        .section-title {
            font-size: 3rem;
            margin-bottom: 30px;
        }

        /* Cards */
        .custom-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            height: 100%;
            transition: transform 0.3s, background-color 0.3s;
        }
        .custom-card:hover {
            background-color: var(--bg-card-hover);
            transform: translateY(-5px);
        }
        .skill-pill {
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 5px;
        }
        .skill-pill i { color: var(--gold); font-size: 0.6rem; }
        
        .project-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: #1a1b23;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 2rem;
        }

        /* Contact Form */
        .form-control {
            background-color: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 8px;
            padding: 12px 20px;
        }
        .form-control:focus {
            background-color: rgba(255,255,255,0.02);
            border-color: var(--gold);
            color: var(--text-main);
            box-shadow: none;
        }
        label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }
        .contact-info-box {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }
        .contact-info-box i {
            color: var(--gold);
            font-size: 1.2rem;
            background: rgba(74, 158, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
        }

        /* Mobile Responsive - Extra Small Devices (320px - 576px) */
        @media (max-width: 575.98px) {
            /* Navbar Mobile Responsive */
            .navbar {
                padding: 0.5rem 0;
            }
            
            .navbar-brand img {
                height: 50px !important;
                width: auto;
            }
            
            .nav-link {
                font-size: 0.7rem;
                margin: 0 5px;
                padding: 8px 0;
            }
            
            .navbar-toggler {
                padding: 0.3rem 0.6rem !important;
                font-size: 1rem !important;
                border: 1.5px solid var(--gold) !important;
            }
            
            .navbar-toggler i {
                font-size: 1rem !important;
            }
            
            .hero-section {
                min-height: auto;
                padding-top: 80px;
                padding-bottom: 40px;
            }
            
            .hero-title {
                font-size: 2rem;
                margin-top: 20px;
                margin-bottom: 15px;
                line-height: 1.2;
            }
            
            .badge-custom {
                font-size: 0.65rem;
                padding: 5px 12px;
                margin-bottom: 20px;
            }
            
            .hero-graphics {
                height: auto;
                margin-bottom: 30px;
                margin-top: 20px;
            }
            
            .circle-main {
                width: 220px;
                height: 220px;
            }
            
            .orbit {
                width: 320px;
                height: 320px;
            }
            
            .hero-section p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 20px;
            }
            
            .d-flex.flex-wrap.gap-3 {
                flex-direction: column;
                gap: 10px !important;
            }
            
            .d-flex.flex-wrap.gap-3 .btn {
                width: 100%;
                text-align: center;
                padding: 12px 16px;
                font-size: 0.9rem;
            }
            
            .social-links {
                margin-top: 15px;
                justify-content: center;
                gap: 10px !important;
            }
            
            .social-links a {
                width: 40px;
                height: 40px;
                font-size: 0.95rem;
            }
            
            .section-padding {
                padding: 30px 0 !important;
            }
            
            .section-title {
                font-size: 1.8rem;
                margin-bottom: 15px !important;
            }
            
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .pe-lg-5 {
                padding-right: 0 !important;
            }
            
            p {
                font-size: 0.95rem !important;
                line-height: 1.6 !important;
            }
        }

        /* Tablet - Small Devices (576px - 768px) */
        @media (max-width: 767.98px) {
            /* Navbar Tablet Responsive */
            .navbar-brand img {
                height: 55px !important;
            }
            
            .nav-link {
                font-size: 0.7rem;
                margin: 0 8px;
            }
            
            .hero-title {
                font-size: 2.8rem;
                margin-top: 20px;
                margin-bottom: 20px;
            }
            
            .hero-graphics {
                height: auto;
                margin-bottom: 30px;
            }
            
            .circle-main {
                width: 250px;
                height: 250px;
            }
            
            .orbit {
                width: 380px;
                height: 380px;
            }
            
            .section-title {
                font-size: 2.2rem;
                margin-bottom: 20px !important;
            }
            
            .social-links {
                margin-top: 15px;
                gap: 10px !important;
            }
            
            .social-links a {
                width: 42px;
                height: 42px;
            }
            
            .section-padding {
                padding: 40px 0 !important;
            }
        }

        /* Medium Devices (768px - 992px) */
        @media (max-width: 991.98px) {
            /* Navbar Medium Responsive */
            .navbar-brand img {
                height: 60px !important;
            }
            
            .nav-link {
                font-size: 0.7rem;
                margin: 0 10px;
            }
            
            .hero-section {
                padding-top: 100px;
            }
            
            .hero-title {
                font-size: 3.5rem;
            }
            
            .hero-graphics {
                height: auto;
                margin-top: 30px;
            }
            
            .circle-main {
                width: 280px;
                height: 280px;
            }
            
            .orbit {
                width: 420px;
                height: 420px;
            }
            
            .social-links {
                margin-top: 15px;
                gap: 12px !important;
            }
            
            .social-links a {
                width: 43px;
                height: 43px;
            }
            
            .section-padding {
                padding: 50px 0 !important;
            }
        }

        /* Large Devices (992px and above) */
        @media (min-width: 992px) {
            /* Navbar Desktop Responsive */
            .navbar-brand img {
                height: 70px !important;
            }
            
            .nav-link {
                font-size: 0.75rem;
                margin: 0 10px;
            }
            
            .hero-section {
                min-height: 100vh;
                display: flex;
                align-items: center;
            }
            
            .hero-graphics {
                height: 400px;
            }
            
            .social-links {
                margin-top: 15px;
                gap: 12px;
            }
            
            .social-links a {
                width: 45px;
                height: 45px;
            }
        }

        /* Available for Work Badge Responsive */
        .available-badge {
            bottom: 40px !important;
            right: -40px !important;
        }

        @media (max-width: 991.98px) {
            .available-badge {
                bottom: 20px !important;
                right: 20px !important;
                font-size: 0.8rem;
                padding: 8px 14px !important;
            }
            
            .available-badge span:first-child {
                width: 8px !important;
                height: 8px !important;
            }
        }

        /* Control navbar-toggler visibility per breakpoint */
        @media (min-width: 992px) {
            .navbar-toggler {
                display: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .navbar-toggler {
                display: flex !important;
            }
        }

        @media (max-width: 575.98px) {
            .available-badge {
                bottom: 15px !important;
                right: 15px !important;
                font-size: 0.75rem;
                padding: 6px 12px !important;
            }
            
            .available-badge span:first-child {
                width: 6px !important;
                height: 6px !important;
            }
        }
    </style>
</head>
<body> <!-- Removed native Bootstrap scrollspy from body -->

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="assets/logo.png" alt="Tahsin Ahmmed" style="height: 70px; width: auto; object-fit: contain; background-color: transparent; padding: 0;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto py-4 py-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="#education">Education</a></li>
                    <li class="nav-item"><a class="nav-link" href="#certs">Certs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#publications">Publications</a></li>
                    <li class="nav-item"><a class="nav-link" href="#extracurricular">Extracurricular</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>