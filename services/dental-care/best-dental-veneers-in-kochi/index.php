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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        } */

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: 600;
            /* line-height: 1.3; */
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

        .hero-section {
            /* background: linear-gradient(135deg, var(--secondary-color) 0%, #1a3a6b 100%); */
            background: linear-gradient(135deg, #372513 0%, #e4a86eba 100%);
            color: var(--title-color);
            padding: 11rem 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('../../../assets/images/background/veneers.jpg') center/cover;
            opacity: 0.15;
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--title-color);
        }

        .hero-tagline {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            color: var(--theme-color);
            font-weight: 500;
        }

        .hero-text {
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
            line-height: 1.8;
            max-width: 800px;
            color: var(--font-color-light);
        }

        .btn-primary-custom {
            background: var(--theme-color);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
            color: var(--secondary-color);
            text-decoration: none;
            display: inline-block;
            margin-right: 1rem;
            margin-bottom: 1rem;
        }

        .btn-primary-custom:hover {
            background: #d69854;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(228, 168, 110, 0.3);
            color: var(--secondary-color);
        }

        .btn-secondary-custom {
            background: transparent;
            border: 2px solid var(--theme-color);
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
            color: var(--title-color);
            text-decoration: none;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .btn-secondary-custom:hover {
            background: var(--theme-color);
            color: var(--secondary-color);
            transform: translateY(-3px);
        }

        .section {
            padding: 80px 0;
        }

        .section-alt {
            background: #f8f9fa;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
            text-align: center;
        }

        .section-subtitle {
            font-size: 1.1rem;
            color: var(--font-color-dark);
            text-align: center;
            /* max-width: 800px; */
            margin: 0 auto 3rem;
            line-height: 1.8;
        }

        .text-light {
            color: var(--font-color-light);
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
            background: white;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card-custom .card-body {
            padding: 2rem;
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--theme-color) 0%, #d69854 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
            color: white;
        }

        #about img {
            width: 537px;
        }

        #about p {
            color: var(--font-color-light);
            font-size: 1.1rem;
            line-height: 1.6;
            text-align: left;
        }

        #about h2 {
            text-align: left;
        }

        #about a {
            text-align: left;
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

        .benefit-item {
            display: flex;
            background: white;
            padding: 1.5rem .5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid var(--theme-color);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
        }

        .benefit-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .benefit-item i {
            color: var(--theme-color);
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        #what-are-veneers h2,
        #about h2,
        #treatments h2,
        #why-us h2 {
            font-size: 2.7rem;
        }

        .benefit-item strong {
            color: var(--secondary-color);
            /* font-size: 1.5rem;
            margin-right: 1rem; */
        }

        .step-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            position: relative;
            margin-bottom: 2rem;
            transition: all 0.3s;
        }

        .step-card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .step-number {
            position: absolute;
            top: -20px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: var(--theme-color);
            color: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(228, 168, 110, 0.4);
        }

        .step-card h4 {
            margin-top: 1rem;
            color: var(--secondary-color);
            font-size: 1.3rem;
        }

        .step-card p {
            color: var(--font-color-dark);
        }

        .treatment-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
            border-top: 4px solid var(--theme-color);
        }

        .treatment-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .treatment-card i {
            font-size: 3rem;
            color: var(--theme-color);
            margin-bottom: 1.5rem;
        }

        .treatment-card h4 {
            color: var(--secondary-color);
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .why-choose-item {
            display: flex;
            align-items: start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .why-choose-item:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateX(10px);
        }

        .why-choose-item i {
            font-size: 2rem;
            color: var(--theme-color);
            margin-right: 1.5rem;
            min-width: 40px;
        }

        .why-choose-item h5 {
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }

        .why-choose-item p {
            margin: 0;
            font-size: 1.1rem;
            color: #333;
        }

        @media (max-width: 990px) {
            #about img {
                height: 367px;
                width: 708px;
            }

            #about p {
                font-size: 16px !important;
                text-align: center;
            }

            #about h2 {
                text-align: center;
            }

            #about .about-section-content {
                text-align: center !important;
            }


        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-tagline {
                font-size: 1.1rem;
            }

            .hero-text {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .btn-primary-custom,
            .btn-secondary-custom {
                padding: 12px 30px;
                font-size: 1rem;
            }
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 550px) {

            .hero-section {
                padding: 6rem 0 80px;
            }

            .hero-text {
                font-size: 14px !important;
            }

            .section-subtitle {
                font-size: 14px !important;
            }

            #what-are-veneers h2,
            #about h2,
            #treatments h2,
            #why-us h2 {
                font-size: 1.8rem;
            }

            #about img {
                height: 280px;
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
            <section id="home" class="hero-section">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12 hero-content animate-fade-in">
                            <h1>Best Dental Veneers in Kochi | Smiligne</h1>
                            <p class="hero-tagline">Transform your smile with the Best Dental Veneers in Kochi crafted for natural beauty and durability.</p>
                            <p class="hero-text">
                                Welcome to Smiligne, your trusted destination for the Best Dental Veneers in Kochi. Under the leadership of Dr. Saranya Jay, our experienced dental team provides precise, customized veneer treatments to correct imperfections, improve tooth alignment, and create a radiant smile.
                            </p>
                            <div class="mt-4">
                                <a href="https://smiligne.com/contact/" class="btn-primary-custom">
                                    <i class="bi bi-calendar-check me-2"></i>Book Consultation
                                </a>
                                <a href="https://smiligne.com/contact/" class="btn-secondary-custom">
                                    <i class="bi bi-whatsapp me-2"></i>WhatsApp Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="about" class="section ">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 mb-4 mb-lg-0">
                            <img src="../../../assets/images/service/dental-veneers-dentalcare.png" alt="Smiligne Clinic" class="img-fluid rounded shadow-lg">
                        </div>
                        <div class="col-lg-6 text-left about-section-content">
                            <h2 class="section-title-light ">Experience the Best Dental Veneers in Kochi at Smiligne</h2>
                            <p class="mt-4">
                                At Smiligne, our team specializes in delivering the Best Dental Veneers in Kochi, combining modern technology with personalized care. Each veneer is custom-made to match your natural teeth in shape, size, and shade, ensuring long-lasting and natural results.
                            </p>
                            <a href="#contact" class="btn-primary-custom mt-3">
                                Start Your Veneer Journey
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section id="what-are-veneers" class="section section-alt">
                <div class="container">
                    <h2 class="section-title text-center mb-2">Understanding the Benefits of the Best Dental Veneers in Kochi</h2>
                    <p class="section-subtitle">
                        Dental veneers are thin, durable shells bonded to the front surface of teeth to enhance appearance and correct minor dental imperfections. The Best Dental Veneers in Kochi at Smiligne are designed to provide aesthetic and functional improvements with precision.
                    </p>

                    <div class="row mt-5">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="benefit-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <strong>Fixes discoloration, chips,and wear</strong>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="benefit-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <strong>Closes small gaps and uneven edges</strong>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="benefit-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <strong>Improves tooth shape and alignment</strong>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-4">
                            <div class="benefit-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <strong>Offers long-lasting, stain-resistant results and durability</strong>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 mb-4">
                            <div class="benefit-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <strong>Enhances smile confidence and overall appearance</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="treatments" class="section">
                <div class="container">
                    <h2 class="section-title-light text-center">Comprehensive Veneer Options at Smiligne in Kochi</h2>
                    <p class="section-subtitle text-light">
                        At Smiligne, we provide a wide range of veneer treatments to ensure you get the Best Dental Veneers in Kochi tailored to your needs:
                    </p>

                    <div class="row mt-5">
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-gem"></i>
                                <h4>Porcelain Veneers</h4>
                                <p>Premium quality veneers with natural translucency and durability</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-stars"></i>
                                <h4>Ceramic Laminates</h4>
                                <p>Ultra-thin, stain-resistant ceramic shells for minimal preparation</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-heart-pulse"></i>
                                <h4>Non-Prep Veneers</h4>
                                <p>No-drill veneers that preserve your natural tooth structure</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-palette"></i>
                                <h4>Composite Veneers</h4>
                                <p>Same-day veneers sculpted directly on your teeth</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-emoji-smile"></i>
                                <h4>Full Smile Makeovers</h4>
                                <p>Complete transformation with multiple veneer placements</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="treatment-card">
                                <i class="bi bi-align-center"></i>
                                <h4>Gap Correction Veneers</h4>
                                <p>Specially designed veneers for gaps and misaligned teeth</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="#contact" class="btn-primary-custom">
                            Explore Veneer Options
                        </a>
                    </div>
                </div>
            </section>

            <section id="process" class="section section-alt">
                <div class="container">
                    <h2 class="section-title">Step-by-Step Journey to the Best Dental Veneers in Kochi</h2>
                    <p class="section-subtitle">
                        Our comprehensive process ensures you receive personalized care and exceptional results at every stage.
                    </p>

                    <div class="row mt-5">
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">1</div>
                                <h4>Consultation</h4>
                                <p>Evaluate your smile goals and veneer options.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">2</div>
                                <h4>Digital Smile Design</h4>
                                <p>Preview your veneers with advanced imaging.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">3</div>
                                <h4>Tooth Preparation</h4>
                                <p>Minimal shaping, if necessary.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">4</div>
                                <h4>Custom Veneer Fabrication</h4>
                                <p>Precision-crafted veneers for your smile.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">5</div>
                                <h4>Placement & Bonding</h4>
                                <p>Bonding: Secure, natural-looking veneers.</p>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="step-card">
                                <div class="step-number">6</div>
                                <h4>Aftercare Guidance</h4>
                                <p>Maintain long-lasting results.</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="https://smiligne.com/contact/" class="btn-primary-custom">
                            Book Your Consultation
                        </a>
                    </div>
                </div>
            </section>

            <section id="why-us" class="section">
                <div class="container">
                    <h2 class="section-title-light text-center">Why We Provide the Best Dental Veneers in Kochi</h2>
                    <p class="section-subtitle text-light">
                        Choosing Smiligne means trusting your smile to experts who specialize in veneers and prioritize precision, aesthetics, and patient comfort.
                    </p>

                    <div class="row mt-5">
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-award"></i>
                                <div>
                                    <h5>Skilled Dental Team</h5>
                                    <p>Experienced professionals specialized in precision veneer placement</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-brush"></i>
                                <div>
                                    <h5>Custom Veneers</h5>
                                    <p>Tailored for natural appearance matching your unique facial features</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-laptop"></i>
                                <div>
                                    <h5>Digital Planning</h5>
                                    <p>Advanced technology for precise outcomes and predictable results</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <h5>Minimally Invasive</h5>
                                    <p>Comfortable procedures that preserve your natural tooth structure</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-clock-history"></i>
                                <div>
                                    <h5>Long-Lasting Results</h5>
                                    <p>Stain-resistant veneer solutions built to endure for years</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="why-choose-item">
                                <i class="bi bi-heart"></i>
                                <div>
                                    <h5>Patient-Focused Care</h5>
                                    <p>Modern clinic environment with personalized attention to your needs</p>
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
                        <h2 class="section-title">Veneer Transformations at Smiligne</h2>
                        <p class="section-subtitle">
                            Our patients’ transformations showcase the quality and effectiveness of the Best Dental Veneers in Kochi. Explore real-life before-and-after results created by our expert dental team.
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
                                            <img src="../../../assets/images/transformation/transformation-veneers.png  " alt="Patient 2" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>
                                <!-- Slide 3 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/mary.png" alt="Patient 2" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 4 -->
                                <div class="carousel-slide">
                                    <div class="before-after-card">
                                        <div class="before-after-image">
                                            <img src="../../../assets/images/transformation/vivek.png" alt="Patient 3" class="img-fluid" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 5 -->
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
                                            1. How long do the best dental veneers in Kochi last?
                                        </button>
                                    </h3>
                                    <div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Typically, dental veneers last 10–15 years with proper oral care and regular dental check-ups.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                            2. Are veneers painful to place?
                                        </button>
                                    </h3>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            No, the procedure is gentle and minimally invasive, ensuring maximum comfort during treatment.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                            3. Can veneers fix gaps and uneven teeth?
                                        </button>
                                    </h3>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, veneers are ideal for correcting minor gaps, uneven teeth, and other cosmetic imperfections.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                            4. Will veneers look natural?
                                        </button>
                                    </h3>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, each veneer is custom-designed to match your natural tooth shape, size, and color perfectly.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                            5. How much do veneers cost in Kochi?
                                        </button>
                                    </h3>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The cost varies depending on the material used and the number of teeth treated. A detailed estimate is provided after consultation.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item fade-in-element">
                                    <h3 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                            6. Are veneers suitable for all teeth?
                                        </button>
                                    </h3>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Suitability is determined after a thorough dental examination to ensure the best results.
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
                        <h2 class="section-title">Get the Best Dental Veneers in Kochi at Smiligne
                        </h2>
                        <p class="section-content mb-4"> Transform your smile with the Best Dental Veneers in Kochi at Smiligne. Our expert dental team, guided by Dr. Saranya Jay, delivers precise,</p>
                        <p class="cta-subtext">natural-looking veneers designed to last. Begin your journey to a confident, radiant smile today.</p>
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