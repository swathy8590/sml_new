<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Smiligne – Orthodontic Clinic</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Fav Icon -->
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon" />
    <link rel="canonical" href="https://smiligne.com/services/best-cosmetic-dental-clinic-in-kochi/">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <!-- Stylesheets -->
    <link href="../../../assets/css/font-awesome-all.css" rel="stylesheet" />
    <link href="../../../assets/css/flaticon.css" rel="stylesheet" />
    <link href="../../../assets/css/owl.css" rel="stylesheet" />
    <link href="../../../assets/css/bootstrap.css" rel="stylesheet" />
    <link href="../../../assets/css/jquery.fancybox.min.css" rel="stylesheet" />
    <link href="../../../assets/css/animate.css" rel="stylesheet" />
    <link href="../../../assets/css/nice-select.css" rel="stylesheet" />
    <link href="../../../assets/css/elpath.css" rel="stylesheet" />
    <link
        href="../../../assets/css/color/theme-color.css"
        id="jssDefault"
        rel="stylesheet" />
    <link href="../../../assets/css/switcher-style.css" rel="stylesheet" />
    <link href="../../../assets/css/odometer.css" rel="stylesheet" />
    <link href="../../../assets/css/rtl.css" rel="stylesheet" />
    <link href="../../../assets/css/style.css" rel="stylesheet" />
    <link href="../../../assets/css/responsive.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../../assets/css/module-css/cosmetic-dental.css">
    <link rel="stylesheet" href="../../../assets/css/module-css/service-faq.css" />
    <link rel="stylesheet" href="../../../assets/css/module-css/service-cta.css" />
    <link href="../../../assets/css/module-css/dental-impliments.css" rel="stylesheet" />


    <style>
        :root {
            --theme-color: #e4a86e;
            --theme-light: #f5e6d3;
            /* --secondary-color: #172951; */
            --secondary-dark: #0f1a2e;
            --accent-teal: #4a9b9e;
            --accent-light: #f8f9fa;
            --title-color: #fff;
            --text-dark: #1a1a1a;
            --text-light: #6c757d;
            --border-color: #e0e0e0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        .smiligne-page {
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            padding: 1.2rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(228, 168, 110, 0.1);
        }

        .navbar.scrolled {
            padding: 0.8rem 0;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            color: var(--title-color) !important;
            display: flex;
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .navbar-brand:hover {
            transform: scale(1.08);
            color: var(--theme-color) !important;
        }

        .navbar-brand svg {
            color: var(--theme-color);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover svg {
            filter: drop-shadow(0 0 8px rgba(228, 168, 110, 0.4));
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.75) !important;
            font-weight: 500;
            margin: 0 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            font-size: 0.95rem;
        }

        .nav-link:hover {
            color: var(--theme-color) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--theme-color);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Buttons */
        .btn-theme {
            background: linear-gradient(135deg, var(--theme-color) 0%, #d89754 100%);
            color: var(--secondary-color);
            border: none;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            /* border-radius: 12px; */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(228, 168, 110, 0.25);
        }

        .btn-theme::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-theme:hover::before {
            left: 100%;
        }

        .btn-theme:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(228, 168, 110, 0.35);
            color: var(--secondary-color);
        }

        .btn-theme:active {
            transform: translateY(-1px);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            /* background: linear-gradient(135deg, var(--secondary-color) 0%, #0f1a2e 50%, #1a2a4a 100%); */
            color: var(--title-color);
            padding-top: 80px;
            /* min-height: 100vh; */
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .banner-bg {
            background-image: url(../../../assets/images/background/background-image2.jpg);

        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(228, 168, 110, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(74, 155, 158, 0.04) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.2;
            /* background:
                radial-gradient(circle at 10% 20%, rgba(228, 168, 110, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(74, 155, 158, 0.08) 0%, transparent 50%);
            opacity: 0.6; */
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            color: var(--title-color);
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s 0.1s both;
            background: linear-gradient(135deg, var(--title-color) 0%, rgba(255, 255, 255, 0.9) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-tagline {
            color: var(--theme-color);
            font-size: 1.4rem;
            animation: fadeInUp 0.8s 0.2s both;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .hero-description {
            color: rgba(255, 255, 255, 0.85);
            animation: fadeInUp 0.8s 0.3s both;
            font-size: 1.05rem;
            max-width: 600px;
            margin: 1.5rem auto;
            line-height: 1.8;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        #about {
            background: #172b4d;
            /* match your dark blue */
        }

        #about h2 {
            font-size: 3rem;
        }

        .hero-img {
            max-width: 90%;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }


        /* Text Utilities */
        .text-theme {
            color: var(--theme-color) !important;
        }

        .bg-secondary {
            background-color: var(--secondary-color) !important;
        }

        /* ================= LEFT CARD ================= */
        .benefits-card1 {
            border-radius: 22px;
            border: 1px solid #e3a867;
            background: #ffffff;
        }

        /* Left list */
        .benefits-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            font-size: 16px;
            color: #333;
        }

        .benefits-list i {
            color: #e3a867;
            font-size: 18px;
        }

        .benefits-card1:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 60px rgba(220, 220, 220, 0.45);
            transition: all 0.4s ease;
        }


        /* ================= RIGHT CARD ================= */
        .benefits-card {
            background: linear-gradient(135deg, #ffcda3 0%, #d18c45 100%);
            border-radius: 26px;
            color: #172951;
            box-shadow: 0 18px 45px rgba(209, 140, 69, 0.35);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        /* Hover */
        .benefits-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 28px 60px rgba(209, 140, 69, 0.45);
        }

        /* Benefits list */
        .benefits-highlight li {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
            font-size: 16px;
            font-weight: 500;
        }

        /* Icon circle */
        .icon-circle {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(23, 41, 81, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .icon-circle i {
            font-size: 18px;
            color: #172951;
        }

        /* Title */
        .benefits-card h3 {
            font-size: 24px;
            color: #172951;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {

            .benefits-card,
            .benefits-card1 {
                padding: 1.75rem !important;
            }
        }


        /* Treatment Cards */
        .treatment-card {
            background: white;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .treatment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(228, 168, 110, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .treatment-card:hover {
            transform: translateY(-12px);
            border-color: var(--theme-color);
            box-shadow: 0 20px 50px rgba(228, 168, 110, 0.25);
        }

        .treatment-card:hover::before {
            left: 100%;
        }

        .treatment-card h5 {
            position: relative;
            z-index: 1;
            font-weight: 700;
            color: var(--secondary-color);
        }

        /* Step Cards */
        .step-card {
            position: relative;
            padding: 2.5rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid var(--theme-light);
            overflow: hidden;
        }

        .step-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(180deg, var(--theme-color) 0%, var(--accent-teal) 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .step-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(228, 168, 110, 0.2);
            border-color: var(--theme-color);
        }

        .step-card:hover::before {
            transform: scaleY(1);
        }

        .step-number {
            font-size: 3.5rem;
            font-weight: 900;
            background: linear-gradient(135deg, var(--theme-color) 0%, var(--accent-teal) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 1;
            line-height: 1;
            margin-bottom: 1rem;
        }

        .step-card h4 {
            color: var(--secondary-color);
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        /* Why Cards */
        .why-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .why-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: -100%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(228, 168, 110, 0.05) 0%, transparent 70%);
            transition: right 0.4s ease;
            z-index: 0;
        }

        .why-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(228, 168, 110, 0.15);
            border-color: var(--theme-color);
        }

        .why-card:hover::after {
            right: 0;
        }

        .why-card * {
            position: relative;
            z-index: 1;
        }

        .why-card svg {
            color: var(--theme-color) !important;
        }

        .why-card p {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Sections */
        section {
            scroll-margin-top: 80px;
            position: relative;
        }

        .display-3,
        .display-5,
        .display-6 {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--text-dark);
        }

        .display-5,
        .display-6 {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Section Backgrounds */
        .bg-light {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9f0f5 100%) !important;
        }

        .bg-secondary {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%) !important;
        }

        /* ================= PROCESS SECTION ================= */
        .process-section {
            padding: 5rem 0;
            background: #ffffff;
        }

        .process-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #172951;
            margin-bottom: 0.5rem;
        }

        .process-subtitle {
            color: #6c757d;
            font-size: 1.05rem;
        }

        /* ================= PROCESS CARD ================= */
        .process-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 2.5rem 2rem;
            height: 100%;
            border: 1.5px solid #f1e3d3;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        /* Hover animation */
        .process-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.12);
            border-color: var(--theme-color);
        }

        /* Golden number */
        .process-number {
            font-size: 3.2rem;
            font-weight: 900;
            color: #d6a469;
            margin-bottom: 1rem;
            line-height: 1;
            transition: transform 0.4s ease;
        }

        /* Number animation */
        .process-card:hover .process-number {
            transform: scale(1.1);
        }

        /* Title */
        .process-card h5 {
            font-weight: 700;
            color: #172951;
            margin-bottom: 0.6rem;
        }

        /* Description */
        .process-card p {
            color: #5f6c7b;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Glow effect */
        .process-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right,
                    rgba(228, 168, 110, 0.15),
                    transparent 60%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .process-card:hover::after {
            opacity: 1;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .process-title {
                font-size: 2rem;
            }

            .process-card {
                padding: 2rem 1.5rem;
            }

            .process-number {
                font-size: 2.5rem;
            }
        }


        /* ================= WHY US SECTION ================= */
        .why-us-section {
            background-color: #172951;
            padding: 80px 0;
        }

        /* Title */
        .why-us-title {
            font-size: 42px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 15px;
        }

        /* Subtitle */
        .why-us-subtitle {
            font-size: 17px;
            color: #cfd8e3;
            max-width: 900px;
            margin: 0 auto;
        }

        /* ================= CARD ================= */
        .why-us-card {
            background: #ffffff;
            border-radius: 18px;
            /* padding: 22px 28px; */
            padding: 12px 0px 12px 12px;
            display: flex;
            align-items: center;
            gap: 18px;
            height: 100%;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
        }

        /* Hover effect */
        .why-us-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }

        /* Icon */
        .why-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(214, 164, 105, 0.15);
            color: #d6a469;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.4s ease;
        }

        /* Icon animation */
        .why-us-card:hover .why-icon {
            transform: scale(1.15) rotate(6deg);
        }

        /* Text */
        .why-us-card p {
            font-size: 17px;
            font-weight: 600;
            color: #172951;
            margin: 0;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 992px) {
            .why-us-title {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .why-us-card {
                padding: 20px;
            }

            .why-us-card p {
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .why-us-title {
                font-size: 30px;
            }

            .why-us-subtitle {
                font-size: 15px;
            }
        }


        /* Text Selection */
        ::selection {
            background: var(--theme-color);
            color: var(--secondary-color);
        }

        ::-webkit-selection {
            background: var(--theme-color);
            color: var(--secondary-color);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--accent-light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--theme-color);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #d89754;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-section p {
                font-size: 1.25rem;
            }

            .hero-tagline {
                font-size: 1.2rem;
            }

            .navbar-collapse {
                background-color: var(--secondary-dark);
                padding: 1rem;
                margin-top: 1rem;
                border-radius: 12px;
            }

            .nav-link {
                margin: 0.5rem 0;
            }
        }

        @media (max-width: 767px) {
            .hero-title {
                font-size: 2rem !important;
                -webkit-text-fill-color: unset;
            }

            .display-5 {
                font-size: 1.8rem;
                -webkit-text-fill-color: unset;
            }

            .step-number {
                font-size: 2rem;
                -webkit-text-fill-color: unset;
            }

            .treatment-card,
            .step-card,
            .why-card {
                border-radius: 16px;
            }

            section {
                padding: 3rem 1rem !important;
            }

            .hero-section p {
                font-size: 0.95rem !important;
            }
        }

        /* Button Animations */
        .btn-theme svg {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-theme:hover svg {
            transform: translateX(5px);
        }

        /* Focus States */
        .btn-theme:focus,
        .nav-link:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(228, 168, 110, 0.3);
        }

        /* Link Hover Effects */
        a {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Container Padding */
        section {
            padding: 5rem 0;
        }

        section.py-5 {
            padding: 5rem 0 !important;
        }

        /* Typography Enhancements */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        p {
            letter-spacing: 0.3px;
        }

        /* Shadow Layers */
        .shadow-sm {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08) !important;
        }

        .shadow {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12) !important;
        }

        .shadow-lg {
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>

<body>

    <div class="boxed_wrapper ltr">

        <!-- main header -->
        <header class="main-header header-style-two">
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo">
                                <a href="https://smiligne.com"><img src="../../../assets/images/logos/logo.jpg" alt="Best Cosmetic Dental Clinic in Kochi" /></a>
                            </figure>
                        </div>
                        <div class="menu-area">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <i class="icon-bar"></i><i class="icon-bar"></i><i class="icon-bar"></i>
                            </div>
                            <nav class="main-menu navbar-expand-md navbar-light clearfix">
                                <div
                                    class="collapse navbar-collapse show clearfix"
                                    id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <li><a href="https://smiligne.com">Home</a></li>
                                        <li><a href="../../about">About Us</a></li>
                                        <li class="nav-item dropdown">
                                            <a class="nav-link " href="../../services" id="navbarDropdown"
                                                role="button" aria-expanded="false">
                                                Services
                                            </a>
                                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="width: 330px;">
                                                <li><a class="dropdown-item" href="../../services/dental-care">Dental Care</a></li>
                                                <li><a class="dropdown-item" href="../../services/skin-aesthetics">Skin Aesthetics</a></li>
                                                <li><a class="dropdown-item" href="../../services/tmj-therapy">TMJ Therapy</a></li>
                                                <li><a class="dropdown-item" href="../../services/wellness">Wellness</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="../../doctors">Doctors</a></li>
                                        <li><a href="../../transformation">Transformation</a></li>
                                        <li><a href="../../gallery">Gallery</a></li>
                                        <li><a href="../../contact">Contact Us</a></li>
                                    </ul>
                                </div>
                            </nav>
                            <div class="menu-right-content ml_30">
                                <div class="btn-box">
                                    <a href="https://wa.me/+916235266111" class="theme-btn"><i class="fab fa-whatsapp"></i> Enquire Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo">
                                <a href="https://smiligne.com"><img src="../../../assets/images/logos/logo.jpg" alt="" /></a>
                            </figure>
                        </div>
                        <div class="menu-area">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                        </div>
                        <div class="menu-right-content">
                            <div class="btn-box">
                                <a href="https://wa.me/+916235266111" class="theme-btn"><i class="fab fa-whatsapp"></i> Enquire Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end --><!-- Mobile Menu -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            <nav class="menu-box">
                <div class="nav-logo">
                    <a href="https://smiligne.com"><img src="../../../assets/images/logos/logo.jpg" alt="" title="" /></a>
                </div>
                <div class="menu-outer">
                    <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="contact-info">
                    <h4>Contact Info</h4>
                    <ul>
                        <li>Palarivattom, Kochi</li>
                        <li><a href="tel:+91 6235266111">+91 6235266111</a></li>
                        <li><a href="mailto:info@smiligne.com">info@smiligne.com</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        <li>
                            <a
                                href="https://www.facebook.com/profile.php?id=61579306936892"
                                target="blank"><span class="fab fa-facebook-square"></span></a>
                        </li>
                        <li>
                            <a
                                href="https://www.instagram.com/dr_saranya_jays_smiligne/"
                                target="blank"><span class="fab fa-instagram"></span></a>
                        </li>
                        <li>
                            <a href="#"><span class="fab fa-youtube"></span></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- End Mobile Menu --><!-- main-content -->
        <main class="main-content alternat-2">
            <!-- Hero Section -->
            <section id="home" class="hero-section">
                <div class="hero-overlay banner-bg"></div>
                <div class="container">
                    <div class="row align-items-center min-vh-100">
                        <div class="col-lg-8 mx-auto text-center hero-content">
                            <h1 class="display-3 fw-bold mb-4 hero-title">
                                Best Orthodontic Treatment in Ernakulam
                            </h1>

                            <p class="lead mb-4 hero-tagline">
                                Achieve perfectly aligned teeth and a confident smile
                            </p>

                            <p class="fs-5 mb-5 hero-description">
                                Welcome to Smiligne, one of the best orthodontic dental clinics in Ernakulam,
                                offering advanced braces and aligner treatments for all ages.
                            </p>

                            <a href="https://smiligne.com/contact"> <button class="btn btn-theme btn-lg px-5 py-3">
                                    Book Consultation <i class="bi bi-arrow-right ms-2"></i>
                                </button></a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Section -->
            <section id="about" class="py-5">
                <div class="container py-5">
                    <div class="row">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                            <h2 class="display-4 fw-bold mb-4">
                                Transform Your Smile with the Best Orthodontic Treatment
                            </h2>

                            <p class="lead text-muted mb-4">
                                Smiligne combines modern orthodontic technology with personalized care
                                to deliver long-lasting, confident smiles.
                            </p>

                            <a href="https://smiligne.com/contact/"> <button class="btn btn-theme px-4 py-2">
                                    Start Your Orthodontic Journey
                                </button></a>
                        </div>

                        <!-- RIGHT IMAGE -->
                        <div class="col-lg-6 text-center">
                            <img
                                src="../../../assets/images/resource/cosmetic-about.jpg"
                                alt="Orthodontic Treatment"
                                class="img-fluid rounded-4 hero-img" />
                        </div>

                    </div>
                </div>
            </section>


            <!-- Orthodontic Benefits -->
            <section class="py-4 bg-light">
                <div class="container py-5">
                    <h2 class="display-6  fw-bold text-white mb-5 fw-bold mb-4 text-dark text-center">
                        Understanding Orthodontics and Its Benefits
                    </h2>
                    <div class="row align-items-center g-5">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-6">
                            <div class="benefits-card1 p-4 p-lg-5 h-100">


                                <p class="text-muted mb-4">
                                    Orthodontic treatment focuses on correcting misaligned teeth and jaw
                                    irregularities to improve both function and appearance.
                                </p>

                                <ul class="list-unstyled benefits-list">
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Crooked or crowded teeth
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Gaps between teeth
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Overbite, underbite, and crossbite issues
                                    </li>
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        Jaw alignment problems
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- RIGHT BENEFITS CARD -->
                        <div class="col-lg-6">
                            <div class="benefits-card p-4 p-lg-5 h-100">
                                <h3 class="fw-bold mb-4">Benefits</h3>

                                <ul class="list-unstyled benefits-highlight">
                                    <li>
                                        <span class="icon-circle"><i class="bi bi-check"></i></span>
                                        Achieve a perfectly aligned smile
                                    </li>
                                    <li>
                                        <span class="icon-circle"><i class="bi bi-check"></i></span>
                                        Improve oral health and hygiene
                                    </li>
                                    <li>
                                        <span class="icon-circle"><i class="bi bi-check"></i></span>
                                        Reduce risks of tooth decay and gum disease
                                    </li>
                                    <li>
                                        <span class="icon-circle"><i class="bi bi-check"></i></span>
                                        Boost self-confidence and aesthetics
                                    </li>
                                    <li>
                                        <span class="icon-circle"><i class="bi bi-check"></i></span>
                                        Long-lasting functional and aesthetic results
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Treatments -->
            <section id="treatments" class="py-5 bg-secondary">
                <div class="container py-5">
                    <div class="text-center mb-5">
                        <h2 class="display-3 fw-bold text-white mb-3">
                            Advanced Orthodontic Services
                        </h2>
                        <p class="lead text-white-50">
                            A full range of modern orthodontic treatments
                        </p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-emoji-smile fs-1 text-theme mb-3"></i>
                                <h5>Clear Aligners / Invisalign</h5>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-heart fs-1 text-theme mb-3"></i>
                                <h5>Veneers </h5>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-award fs-1 text-theme mb-3"></i>
                                <h5>TMJ Treatment</h5>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-award fs-1 text-theme mb-3"></i>
                                <h5>Metal Braces</h5>
                            </div>
                        </div>


                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-check-circle fs-1 text-theme mb-3"></i>
                                <h5>Ceramic Braces</h5>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-emoji-smile fs-1 text-theme mb-3"></i>
                                <h5>Lingual Braces</h5>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-heart fs-1 text-theme mb-3"></i>
                                <h5>Early Orthodontic Intervention for children</h5>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="treatment-card text-center p-4 h-100">
                                <i class="bi bi-award fs-1 text-theme mb-3"></i>
                                <h5>Retainers for long-term maintenance</h5>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="https://smiligne.com/services"> <button class="btn btn-primary mt-3"> Explore Treatments</button></a>
                    </div>
                </div>
            </section>

            <!-- process -->
            <section id="process" class="process-section">
                <div class="container">

                    <div class="text-center mb-5">
                        <h2 class="process-title">Your Path to a Straighter Smile</h2>
                        <p class="process-subtitle">
                            A step-by-step journey to your perfect smile
                        </p>
                    </div>

                    <div class="row g-4">

                        <!-- Step 01 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="process-card">
                                <div class="process-number">01</div>
                                <h5>Consultation</h5>
                                <p>
                                    We examine your teeth and understand what you want to improve.
                                </p>
                            </div>
                        </div>

                        <!-- Step 02 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="process-card">
                                <div class="process-number">02</div>
                                <h5>Diagnosis & Planning</h5>
                                <p>
                                    Using X-rays, scans, and digital tools, we create a personalized plan.
                                </p>
                            </div>
                        </div>

                        <!-- Step 03 -->
                        <div class="col-lg-4 col-md-6">
                            <div class="process-card">
                                <div class="process-number">03</div>
                                <h5>Treatment</h5>
                                <p>
                                    Braces or aligners are applied carefully to correct your smile.
                                </p>
                            </div>
                        </div>

                        <!-- Step 04 -->
                        <div class="col-lg-6 col-md-6">
                            <div class="process-card">
                                <div class="process-number">04</div>
                                <h5>Monitoring & Adjustments</h5>
                                <p>
                                    Routine visits ensure everything is moving correctly and comfortably.
                                </p>
                            </div>
                        </div>

                        <!-- Step 05 -->
                        <div class="col-lg-6 col-md-12">
                            <div class="process-card">
                                <div class="process-number">05</div>
                                <h5>Retention & Maintenance</h5>
                                <p>
                                    Retainers and follow-up care keep your smile stable and long-lasting.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="text-center mt-5">
                        <a href="https://smiligne.com/contact"> <button class="btn btn-theme btn-lg">
                                Book Your Consultation
                            </button></a>
                    </div>

                </div>
            </section>

            <!-- why choose -->
            <section id="why-us" class="why-us-section">
                <div class="container">
                    <div class="text-center mb-5">
                        <h2 class="why-us-title">
                            Why We're the Best Orthodontic Dental Clinic in Ernakulam
                        </h2>
                        <p class="why-us-subtitle">
                            Smiligne is recognized as one of the best orthodontic dental clinics in
                            Ernakulam for delivering expert care in a comfortable and
                            patient-focused environment.
                        </p>
                    </div>

                    <div class="row g-4 justify-content-center">

                        <div class="col-lg-6">
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="why-us-card">
                                        <span class="why-icon">👨‍⚕️</span>
                                        <p>Experienced orthodontists with advanced training</p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="why-us-card">
                                        <span class="why-icon">🦷</span>
                                        <p>State-of-the-art technology for precise treatment</p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="why-us-card">
                                        <span class="why-icon">❤️</span>
                                        <p>Personalized orthodontic solutions for every patient</p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="why-us-card">
                                        <span class="why-icon">😊</span>
                                        <p>Comfortable and stress-free clinic experience</p>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="why-us-card">
                                        <span class="why-icon">✔️</span>
                                        <p>Long-lasting, natural-looking results</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-6 text-center">
                            <img
                                src="../../../assets/images/resource/dental-procedure.jpg"
                                alt="Orthodontic Treatment"
                                class="img-fluid rounded-4 hero-img" />
                        </div>
                    </div>
                </div>
            </section>

            <!-- testimonials-section -->
            <section class="testimonials-section py-5">
                <div class="auto-container">
                    <div class="text-center mb-5 fade-in-element">
                        <h2 class="section-title">Orthodontic Success Stories at Smiligne</h2>
                        <p class="section-subtitle">
                            Our patients’ journeys reflect the quality and dedication of our orthodontic care. Explore real-life before-and-after transformations and see how Smiligne has helped patients achieve perfectly aligned smiles and boosted confidence.
                        </p>
                    </div>

                    <div class="carousel-wrapper fade-in-element position-relative">
                        <div class="carousel-container overflow-hidden">
                            <div class="carousel-track d-flex transition-all">
                                <!-- Slide 1 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/anjali.png" alt="Patient 1" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 2 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/mary.png" alt="Patient 2" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 3 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/vivek.png" alt="Patient 3" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 4 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/anjali.png" alt="Patient 4" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ✅ Removed arrow buttons -->
                    </div>
                    <div class="text-center mt-3 ">
                        <a href="https://smiligne.com/transformation"> <button class="btn btn-primary mt-3 rounded"> View Transformations</button></a>
                    </div>
                </div>
            </section>

            <section class="faq-section py-5">
                <div class="auto-container">
                    <div class="text-center mb-5 fade-in-element">
                        <h2 class="section-title-light">Frequently Asked Questions</h2>
                    </div>

                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="accordion" id="faqAccordion">

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq0" aria-expanded="true" aria-controls="faq0">
                                            1. How long does orthodontic treatment take?
                                        </button>
                                    </h3>
                                    <div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Treatment varies depending on complexity. Most braces or aligners take between
                                            12–24 months.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                            2. Are orthodontic treatments painful?
                                        </button>
                                    </h3>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Modern techniques and gentle adjustments make treatment comfortable for patients
                                            of all ages.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                            3. Can adults get orthodontic treatment?
                                        </button>
                                    </h3>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, orthodontic treatments are effective for both teenagers and adults.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                            4. How often do I need check-ups?
                                        </button>
                                    </h3>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Typically, every 4–6 weeks for braces and every 6–8 weeks for aligners.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                            5. How much does orthodontic treatment cost in Ernakulam?
                                        </button>
                                    </h3>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Costs vary by treatment type. A personalized consultation provides an accurate quote.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                            6. Will my teeth stay straight after treatment?
                                        </button>
                                    </h3>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, with custom retainers and proper follow-up care, results are long-lasting.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </section>
            <!-- Ready to Get section -->
            <section class="cta-section py-5">
                <div class="auto-container">
                    <div class="cta-card text-center fade-in-element">
                        <h2 class="section-title">Ready for the Best Orthodontic Treatment in Ernakulam?
                        </h2>
                        <p class="section-content mb-4">Take the first step towards a straight, confident smile at Smiligne, one of the best orthodontic dental clinics in Ernakulam. Whether it’s braces, clear aligners, or early orthodontic care, our expert team is here to create the perfect treatment plan for you</p>
                        <p class="cta-subtext">Call Now or Book a Consultation today to begin your smile journey.</p>
                        <div class="cta-buttons mt-4">
                            <a href="https://smiligne.com/contact"><button class="btn btn-primary btn-lg me-3">Book Appointment</button></a>
                        </div>
                    </div>
                </div>
            </section>

        </main>
        <!-- <a href="https://smiligne.com/contact"><button class="btn btn-primary btn-lg me-3">Book Appointment</button></a> -->
        <!-- main-content end --><!-- main-footer -->
        <footer class="main-footer alternat-2">
            <div
                class="bg-layer"
                style="background-image: url(../../assets/images/background/footer-bg.jpg)"></div>
            <div class="auto-container">
                <!-- <div class="footer-top"><div class="top-inner"><figure class="footer-logo"><img src="assets/images/logos/logo.jpg" alt=""></figure><ul class="footer-menu"><li><a href="index.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="research.html">Research</a></li><li><a href="faq.html">Faq’s</a></li><li><a href="contact.html">Contact Us</a></li></ul></div></div> -->
                <div class="widget-section">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget about-widget">
                                <img src="../../../assets/images/logos/logo.png" />
                            </div>
                        </div>
                        <div
                            class="col-lg-3 col-md-6 col-sm-6 col-xs-6 col-6 footer-column">
                            <div class="footer-widget links-widget ml_80">
                                <div class="widget-title">
                                    <h3>Quick Link</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="links-list clearfix">
                                        <li><a href="../../about">About Us</a></li>
                                        <li><a href="../../service">Services</a></li>
                                        <li><a href="../../doctors">Doctors</a></li>
                                        <li><a href="../../transformation">Transformation</a></li>
                                        <li><a href="../../gallery">Gallery</a></li>
                                        <li><a href="../../contact">Contact</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div
                            class="col-lg-2 col-md-6 col-sm-6 col-xs-6 col-6 footer-column">
                            <div class="footer-widget links-widget">
                                <div class="widget-title">
                                    <h3>Services</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="links-list clearfix">
                                        <li><a href="../../services">Dental</a></li>
                                        <li><a href="../../services">Skin</a></li>
                                        <li><a href="../../services">TMJ</a></li>
                                        <li><a href="../../services">Wellness</a></li>
                                        <li><a href="../../Best_invisible_teeth_aligners">Best Invisible Aligners</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget about-widget">
                                <div class="widget-title">
                                    <h3>Contact Us</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="info clearfix">
                                        <li>
                                            <a href="#">Dr Saranya Jay's Smiligne Dental & Skin Clinic<br />41/2097
                                                - A2, First Floor, Chakkalakkal Arcade, Palarivattom
                                                Bypass, Kochi -682028</a>
                                        </li>
                                        <li>
                                            <a href="mailto:info@smiligne.com">info@smiligne.com</a>
                                        </li>
                                        <li><a href="tel:+916235266111">(+91) 6235266111</a></li>
                                        <li><a href="tel:+917676689239">(+91) 7676689239</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="bottom-inner">
                        <ul class="social-links">
                            <li>
                                <h4>Follow Us On</h4>
                            </li>
                            <li>
                                <a
                                    href="https://www.facebook.com/profile.php?id=61579306936892"
                                    target="blank"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a
                                    href="https://www.instagram.com/dr_saranya_jays_smiligne/"
                                    target="blank"><i class="fab fa-instagram"></i></a>
                            </li>
                            <li>
                                <a href="https://smiligne.com"><i class="fab fa-youtube"></i></a>
                            </li>
                        </ul>
                        <div class="copyright">
                            <p>
                                Copyright &copy; <a href="https://smiligne.com">Smiligne</a> | Powered
                                by
                                <a href="https://skepseis.in" target="_blank"><img
                                        src="https://skepseis.in/img/logo-light.png"
                                        style="width: 80px" /></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- main-footer end --><!--Scroll to top-->
        <div class="scroll-to-top">
            <svg class="scroll-top-inner" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
        <a href="tel:+916235266111"><button class="btn-floating phone pulse">
                <img src="https://i.imgur.com/FZuns9L.png" alt="Phone" /><span>Call Now</span>
            </button></a><a
            href="https://api.whatsapp.com/send?phone=916235266111"
            target="_blank"><button class="btn-floating whatsapp pulse">
                <img src="https://i.imgur.com/LBW2Lso.png" alt="WhatsApp" /><span>Send Message</span>
            </button></a><a
            class="enquire-btn "
            href="../contact#contact"
            role="button"
            aria-label="Enquire now"
            title="Enquire now">Enquire now
        </a>
    </div>

    <script src="../../../assets/js/jquery.js"></script>
    <script src="../../../assets/js/bootstrap.min.js"></script>
    <script src="../../../assets/js/owl.js"></script>
    <script src="../../../assets/js/wow.js"></script>
    <script src="../../../assets/js/validation.js"></script>
    <script src="../../../assets/js/jquery.fancybox.js"></script>
    <script src="../../../assets/js/appear.js"></script>
    <script src="../../../assets/js/isotope.js"></script>
    <script src="../../../assets/js/parallax-scroll.js"></script>
    <script src="../../../assets/js/jquery.nice-select.min.js"></script>
    <script src="../../../assets/js/jQuery.style.switcher.min.js"></script>
    <script src="../../../assets/js/language.js"></script>
    <script src="../../../assets/js/scrolltop.min.js"></script>
    <script src="../../../assets/js/gsap.js"></script>
    <script src="../../../assets/js/ScrollTrigger.js"></script>
    <script src="../../../assets/js/SplitText.js"></script>
    <script src="../../../assets/js/odometer.js"></script>
    <script src="../../../assets/js/particles.min.js"></script>
    <script src="../../../assets/js/particles-config.js"></script>
    <script src="../../../assets/js/invisible-aligners.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="../../../assets/js/script.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

</body>

</html>