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
    <!-- <link rel="stylesheet" href="../../../assets/css/module-css/cosmetic-dental.css"> -->
    <link rel="stylesheet" href="../../../assets/css/module-css/service-faq.css" />
    <link rel="stylesheet" href="../../../assets/css/module-css/service-cta.css" />
    <!-- <link href="../../../assets/css/module-css/dental-impliments.css" rel="stylesheet" /> -->


    <style>
        :root {
            --secondary-navy: #2d3e66;
            --font-color-light: #e5e5e5ff;
            --font-color-dark: #2d2d2dff;
        }

        .btn-primary {
            background-color: var(--theme-color);
            border-color: var(--theme-color);
            color: var(--secondary-color);
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .testimonials-section {
            background: #f8f9fa;
            padding: 4rem 0;
        }

        .carousel-container {
            overflow: hidden;
            width: 100%;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.8s ease-in-out;
        }

        .carousel-slide {
            flex: 0 0 50%;
            padding: 10px;
        }

        .before-after-card {
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .before-after-image img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            display: block;
        }

        .btn-theme {
            background-color: var(--theme-color);
            color: var(--secondary-color);
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-theme:hover {
            background-color: #d89854;
            color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(228, 168, 110, 0.3);
        }

        .hero-section {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #243a6b 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        /* .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('../../../assets/images/background/veneers.jpg') center/cover;
            opacity: 0.15;
            z-index: 0;
        } */

        .hero-section .container {
            position: relative;
            z-index: 1;
        }

        .hero-section h1 {
            color: var(--title-color);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }



        .hero-section .lead {
            font-size: 1rem;
            font-weight: 600;
            color: var(--theme-color);
        }

        .hero-section p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
        }


        .benefits-section h3 {
            font-size: 2.7rem;
        }

        .stats-row {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .stat-item {
            text-align: center;
            background: rgb(255 255 255 / 5%);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 1rem 1.5rem;
            box-shadow: 0 20px 40px rgba(18, 18, 18, 0.35);
            transition: background 0.25s ease, border 0.25s ease;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            animation: fadeInUp 1s ease-out;
            font-family: var(--text-font);
        }

        .stat-number {
            transition: transform 0.3s ease;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--theme-color);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--title-color);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .award-icon {
            color: var(--theme-color);
            margin-bottom: 0.5rem;
        }

        .hero-image-placeholder img {
            animation: fadeInUp 1s ease;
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

        .about-section {
            background-color: #f8f9fa;
        }

        .section-title {
            color: var(--secondary-color);
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 1rem;
        }

        .content-box {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .content-box p {
            color: #4a5568;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .why-choose-section {
            background: linear-gradient(135deg, #172b55, #1f3a6d);
            color: white;
        }

        .why-choose-section .section-title-light {
            font-size: 2.7rem;
        }

        .why-choose-section .lead {
            font-size: 1rem;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
        }

        .why-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 1.1rem;
        }

        .why-list li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .why-list li::before {
            content: "✔";
            position: absolute;
            left: 0;
            color: var(--theme-color);
            font-weight: bold;
        }

        .btn-theme {
            position: relative;
            z-index: 1;
            background: var(--theme-color);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-theme:hover {
            background: #d89854;
            color: white;
        }

        /* Doctor Image */
        .doctor-image-wrapper {
            background: white;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
        }

        .doctor-image {
            border-radius: 12px;
            max-width: 320px;
        }

        .doctor-image img {
            padding: 0px 15px;
            background-color: white;
        }

        .doctor-caption {
            font-weight: 600;
            color: #1f3a6d;
        }


        .treatment-section {
            background-color: #f8f9fa;
        }

        .process-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: all 0.3s ease;
            border-left: 4px solid var(--theme-color);
        }

        .process-card:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .process-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--theme-color), #d89854);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .process-card h4 {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .process-card p {
            color: #6b7280;
            margin: 0;
        }

        .benefits-section {
            background: var(--secondary-navy);
        }

        .benefits-list {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
            font-size: 1.1rem;
            color: var(--secondary-color);
            font-weight: 500;
        }

        .benefit-item:last-child {
            border-bottom: none;
        }

        .benefit-item i {
            color: var(--theme-color);
            font-size: 25px;
        }

        .benefit-icon {
            color: var(--theme-color);
            flex-shrink: 0;
        }

        .related-videos-section {
            border-radius: 10px;
            padding: 30px 20px;
        }

        .related-videos-section h3 {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--title-color);
        }


        .video-box video {
            aspect-ratio: 16/9;
            object-fit: contain !important;
            background-color: #000;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .video-box video:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .accordion-item {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
            border-radius: 8px !important;
            overflow: hidden;
        }

        .accordion-button {
            background: transparent;
            color: var(--title-color);
            font-weight: 600;
            padding: 1.5rem;
            border: none;
            font-family: var(--title-font);
        }

        .accordion-button:not(.collapsed) {
            background: rgba(244, 162, 97, 0.1);
            color: var(--theme-color);
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border: none;
        }

        .accordion-body {
            background: rgba(255, 255, 255, 0.03);
            color: rgba(255, 255, 255, 0.8);
            padding: 1.5rem;
            line-height: 1.8;
            font-family: var(--text-font);
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 177.77%;
            /* For YouTube Shorts vertical ratio (9:16) */
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .video-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 20px;
        }

        @media (max-width: 991.98px) {
            .hero-section h1 {
                font-size: 2rem;
                margin-top: 135px;
            }

            .hero-section .hero-image-placeholder {
                margin-top: 50px;
            }

            .why-choose-section .section-title-light {
                font-size: 2rem;
            }

            .why-choose-section {
                text-align: center;
            }

            .why-choose-section a {
                margin-bottom: 20px;
            }

            .why-list {
                width: 475px;
                margin: 0 auto;
                text-align: left;
            }


            .stats-row {
                justify-content: center;
            }

            .section-title {
                font-size: 2rem;
            }

            .section-subtitle {
                font-size: 1.1rem;
            }

            .content-box {
                padding: 2rem 1.5rem;
            }

            .benefits-list {
                padding: 2rem 1.5rem;
            }

            .process-card {
                text-align: center;
            }

            .process-number {
                margin: 0 auto;
            }

            .about-section .content-box p {
                text-align: center;
            }
        }

        @media (max-width: 767.98px) {
            .hero-section h1 {
                font-size: 1.75rem;
            }

            .hero-section .lead {
                font-size: 1.25rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .nav-link.btn-theme {
                margin-left: 0 !important;
                margin-top: 1rem;
            }
        }

        @media (max-width: 500px) {
            .hero-section h1 {
                font-size: 1.5rem;
            }

            .hero-section .lead {
                font-size: 1.1rem;
            }

            .stat-number {
                font-size: 1.75rem;
            }

            .stat-item.stat-box {
                width: 150px;
            }

            .why-list {
                width: auto;
            }
        }

        @media (max-width: 395px) {
            .hero-section h1 {
                font-size: 1.75rem;
            }

            .hero-section .lead {
                font-size: 1.25rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .nav-link.btn-theme {
                margin-left: 0 !important;
                margin-top: 1rem;
            }

            .stat-item.stat-box {
                width: 175px;
            }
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
            <section class="hero-section" id="home">
                <div class="auto-container">
                    <div class="row align-items-center min-vh-100 py-5">
                        <div class="col-lg-6 text-white">
                            <h1 class="display-6 fw-bold mb-4">
                                Best Clear Aligners in Kochi | Dr. Saranya Jay's Smiligne
                            </h1>
                            <p class="lead mb-4">
                                Transform Your Smile with Confidence and Clarity
                            </p>
                            <p class="mb-4">
                                Welcome to Dr. Saranya Jay's Smiligne, your trusted destination for the best clear aligners in Kochi.
                                We help you achieve a healthy, beautifully aligned smile discreetly, comfortably, and with expert care.
                            </p>
                            <p class="mb-5">
                                With advanced digital orthodontic technology and personalized treatment planning, your journey to a perfect smile starts here.
                            </p>

                            <div class="stats-row mb-5">
                                <div class="stat-item">
                                    <div class="stat-number" data-target="320">0+</div>
                                    <div class="stat-label">Invisalign Cases</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number" data-target="240">0+</div>
                                    <div class="stat-label">Completed Cases</div>
                                </div>
                                <div class="stat-item stat-box">
                                    <i class="fas fa-award award-icon " style="font-size:38px;"></i>
                                    <div class="stat-label">Platinum Elite Provider</div>
                                </div>
                            </div>

                            <a href="https://smiligne.com/contact" class="btn btn-theme btn-lg cursor-pointer">
                                Book Free Consultation
                            </a>
                        </div>
                        <div class="col-lg-6">
                            <div class="hero-image-placeholder">
                                <img
                                    src="../../../assets/images/resource/clear-aligner.jpg"
                                    alt="Happy patient with beautiful smile"
                                    class="img-fluid rounded-4 shadow-lg" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="about-section py-5" id="about">
                <div class="auto-container py-5">
                    <div class="row">
                        <div class="col-lg-10 mx-auto">
                            <h2 class="section-title text-center mb-5">
                                Discover the Best Clear Aligners in Kochi
                            </h2>
                            <div class="content-box">
                                <p class="lead mb-4">
                                    If you want a modern, convenient way to straighten your teeth, clear aligners are the perfect choice.
                                </p>
                                <p>
                                    At Dr. Saranya Jay's Smiligne, we offer top-quality clear aligners in Kochi, combining comfort,
                                    effectiveness, and a virtually invisible appearance.
                                </p>
                                <p>
                                    Clear aligners are removable, transparent trays that gently shift your teeth into proper alignment.
                                    This means you can smile confidently during your entire treatment.
                                </p>
                                <p>
                                    Whether you have crowded teeth, gaps, or bite issues, clear aligners are suitable for both adults and teens.
                                    With expert guidance, you can achieve a flawless smile without the discomfort of traditional braces.
                                </p>
                                <div class="text-center mt-5">
                                    <a href="https://smiligne.com/contact" class="btn btn-theme btn-lg">
                                        Book Free Consultation
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="why-choose-section py-5" id="why-choose">
                <div class="auto-container py-5">
                    <div class="row align-items-center">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-7 text-white">
                            <h3 class="section-title-light mb-4">
                                Why Choose Dr. Saranya Jay’s Smiligne?
                            </h3>

                            <p class="lead mb-4">
                                Smiligne stands out as a leading clinic for clear aligner treatment in Kochi because of:
                            </p>

                            <ul class="why-list">
                                <li>Expertise of Dr. Saranya Jay, Platinum Elite Provider</li>
                                <li>Advanced 3D digital scanning for precise treatment</li>
                                <li>Customized aligners designed for comfort and accuracy</li>
                                <li>Personalized care and treatment planning</li>
                                <li>Hundreds of successful smile transformations</li>
                            </ul>

                            <a href="https://smiligne.com/contact" class="btn btn-theme mt-4">
                                Book an Appointment
                            </a>
                        </div>

                        <!-- RIGHT IMAGE -->
                        <div class="col-lg-5 text-center fade-in-element">
                            <figure class="doctor-image mx-auto">
                                <img src="../../../assets/images/service/invisible_aligners/drsaranya.png" alt="Best Invisible Teeth Aligners in Kochi" class="img-fluid rounded-3 shadow" />
                                <figcaption class="mt-3 caption-text">Your Smile, Our Passion.</figcaption>
                            </figure>
                        </div>

                    </div>
                    <!-- Related Videos Section -->
                    <div class="related-videos-section mt-5 pt-4">
                        <div class="text-center mb-4">
                            <h3 class="section-title-light text-center">Related Videos</h3>
                        </div>

                        <div class="row justify-content-center">
                            <!-- Video 1 -->
                            <div class="col-md-4 mb-4">
                                <div class="video-wrapper">
                                    <iframe
                                        src="https://www.youtube.com/embed/fn6FsQOkA48"
                                        title="YouTube video"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                            <!-- Video 2 -->
                            <div class="col-md-4 mb-4">
                                <div class="video-wrapper">
                                    <iframe
                                        src="https://www.youtube.com/embed/E0yZnvX1FaE"
                                        title="YouTube video"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>

                            <!-- Video 3 -->
                            <div class="col-md-4 mb-4">
                                <div class="video-wrapper">
                                    <iframe
                                        src="https://www.youtube.com/embed/_4-Tkx1IUzQ"
                                        title="YouTube video"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section class="treatment-section py-5" id="treatment">
                <div class="auto-container py-5">
                    <h3 class="section-title text-center">
                        How Our Aligner Treatment Works
                    </h3>
                    <p class="text-center mb-5 lead">
                        Straightening your teeth with clear aligners at Smiligne is a smooth, guided process:
                    </p>

                    <div class="row g-4">
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">1</div>
                                <h4>Initial Consultation</h4>
                                <p>Discuss your goals and explore the best aligner options.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">2</div>
                                <h4>Digital Scan & Planning</h4>
                                <p>Our 5D scans create a precise, customized treatment plan showing your smile transformation.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">3</div>
                                <h4>Custom Fabrication</h4>
                                <p>Aligners are made to fit your teeth perfectly for gentle, controlled movement.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">4</div>
                                <h4>Wearing the Aligners</h4>
                                <p>Wear for 20–22 hours daily and switch to a new tray every 1–2 weeks.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">5</div>
                                <h4>Regular Check-ups</h4>
                                <p>Track your progress to ensure teeth move correctly and comfortably.</p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="process-card">
                                <div class="process-number">6</div>
                                <h4>Completion & Retainers</h4>
                                <p>After your treatment, retainers maintain your beautiful smile. This is part of Post-Treatment Care For Dental Aligners.</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="https://smiligne.com/contact" class="btn btn-theme btn-lg">
                            Start Your Smile Journey
                        </a>
                    </div>
                </div>
            </section>

            <section class="benefits-section py-5">
                <div class="auto-container py-5">
                    <h3 class="section-subtitle text-center mb-5">
                        Why Choose Clear Aligners?
                    </h3>

                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="benefits-list">
                                <div class="benefit-item">
                                    <i class="far fa-check-circle"></i>
                                    <span>Virtually invisible</span>
                                </div>
                                <div class="benefit-item">
                                    <i class="far fa-check-circle"></i>
                                    <span>No metal wires or brackets</span>
                                </div>
                                <div class="benefit-item">
                                    <i class="far fa-check-circle"></i>
                                    <span>Easy to remove and clean</span>
                                </div>
                                <div class="benefit-item">
                                    <i class="far fa-check-circle"></i>
                                    <span>Faster and predictable results</span>
                                </div>
                                <div class="benefit-item">
                                    <i class="far fa-check-circle"></i>
                                    <span>Comfortable for daily use</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- testimonials-section -->
            <section class="testimonials-section py-5">
                <div class="auto-container">
                    <div class="text-center mb-5 fade-in-element">
                        <h2 class="section-title"> Ready to Transform Your Smile?</h2>
                        <p class="section-subtitle">
                            Book your free consultation today and take the first step towards the smile you've always wanted. </p>
                    </div>

                    <div class="carousel-wrapper fade-in-element position-relative">
                        <div class="carousel-container overflow-hidden">
                            <div class="carousel-track d-flex transition-all">
                                <!-- Slide 1 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/service/invisible_aligners/Web 4 .JPG" alt="Patient 1" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>
                                <!-- Slide 2 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/service/invisible_aligners/Web 9.jpg" alt="Patient 2" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>
                                <!-- Slide 3 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/service/invisible_aligners/Web 2.JPG" alt="Patient 2" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 4 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/service/invisible_aligners/Web 3.JPG" alt="Patient 3" class="img-fluid" />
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
                                            1. What makes Dr. Saranya Jay the best clear aligners specialist in Kochi?
                                        </button>
                                    </h3>
                                    <div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Dr. Saranya Jay has completed 320+ Invisalign cases with 240+ successful outcomes, recognized for precision, expertise, and personalized care. </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                            2. Are clear aligners really invisible?
                                        </button>
                                    </h3>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes. They are made of clear, transparent material, allowing you to straighten teeth discreetly.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                            3. Are clear aligners painful?
                                        </button>
                                    </h3>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            They are designed for comfort. Slight pressure may occur initially as teeth shift, but no pain from wires or brackets.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                            4. How long does aligner treatment take?
                                        </button>
                                    </h3>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Most treatments last 6–18 months, depending on complexity.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                            5. Can I eat or drink while wearing aligners?
                                        </button>
                                    </h3>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Remove aligners when eating or drinking (except water) to prevent staining and ensure effectiveness.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                            6. Are clear aligners suitable for everyone?
                                        </button>
                                    </h3>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Most adults and teens are candidates. A consultation will confirm suitability.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                            7. How do I clean my clear aligners?
                                        </button>
                                    </h3>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Rinse with lukewarm water and gently brush with a soft toothbrush. Avoid hot water or toothpaste.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                            8.How much do clear aligners cost in Kochi?
                                        </button>
                                    </h3>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Costs vary based on treatment complexity. For clear aligners cost in Kerala or teeth aligners cost in Kerala, book a consultation for a personalized quote.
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
                        <h2 class="section-title">Ready to Get the Best Clear Aligners in Kochi?
                        </h2>
                        <p class="section-content mb-4">Start your journey to a confident, beautiful smile today at Smiligne.</p>

                        <!-- <p class="cta-subtext">natural-looking veneers designed to last. Begin your journey to a confident, radiant smile today.</p> -->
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
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll(".stat-number");
            const duration = 1500;

            counters.forEach(counter => {
                let started = false;

                const animate = () => {
                    if (started) return;
                    started = true;

                    const target = parseInt(counter.dataset.target, 10);
                    const startTime = performance.now();

                    function update(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(Math.max(elapsed / duration, 0), 1);

                        const value = Math.floor(progress * target);
                        counter.innerText = `${value}+`;

                        if (progress < 1) {
                            requestAnimationFrame(update);
                        } else {
                            counter.innerText = `${target}+`;
                        }
                    }

                    requestAnimationFrame(update);
                };

                // OPTIONAL: animate only when visible
                const observer = new IntersectionObserver(entries => {
                    if (entries[0].isIntersecting) {
                        animate();
                        observer.disconnect();
                    }
                }, {
                    threshold: 0.3
                });

                observer.observe(counter);
            });
        });
    </script>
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