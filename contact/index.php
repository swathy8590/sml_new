<?php
// Initialize message as empty
$statusMsg = "";
$statusColor = "";

// Handle form submission
if (isset($_POST['save'])) {

    // Basic sanitization / validation
    $name    = strip_tags(trim($_POST["name"] ?? ""));
    $email   = filter_var(trim($_POST["email"] ?? ""), FILTER_SANITIZE_EMAIL);
    $phone   = strip_tags(trim($_POST["phone"] ?? ""));
    $message = strip_tags(trim($_POST["message"] ?? ""));

    if (empty($name) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $statusMsg = "❌ Please fill in a valid name and email.";
        $statusColor = "red";
    } else {
        $to = "form@smiligne.com";  // Change to your email
        $subject = "New Contact Form Submission from $name";
        $body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";

        // Use a safe From header (avoid user-supplied From addresses if possible)
        $headers  = "From: Smiligne Contact Form <no-reply@smiligne.com>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($to, $subject, $body, $headers)) {
            $statusMsg = "✅ Thank you! Your message has been sent successfully.";
            $statusColor = "green";
        } else {
            $statusMsg = "❌ Sorry, we couldn’t send your message. Please try again later.";
            $statusColor = "red";
        }
    }
}
?>





<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0"
    />
    <title>Contact - Smiligne - Dental, Skin, TMJ & Wellness Clinic</title>
    <!-- SEO Meta Description -->
    <meta
      name="description"
      content="At Smiligne, we believe that every smile and every skin deserves the finest care. Founded by renowned orthodontist and aesthetic expert Dr. Saranya Jay, our clinic offers advanced care in Dental Health, Aesthetic Cosmatology, TMJ, and Holistic Wellness — all under one roof."
    />
    <meta name="author" content="Skepseis India" />
    <meta
      name="keywords"
      content="Dental Clinic, Skin Clinic, TMJ Clinic, Wellness Clinic, Invisalign & Braces, Cosmetic Dentistry, Dental Implants, Smile Makeovers, Pediatric Dentistry, Preventive & Restorative Care, TMJ & Neuromuscular Therapy, Clinical Facials & Peels, Acne & Scar Treatments, Anti-aging Solutions, Skin Brightening, Crystal Cosmetology, TMJ therapy"
    />
    <meta
      property="og:title"
      content="Contact - Smiligne - Dental, Skin, TMJ & Wellness Clinic"
    />
    <meta
      property="og:description"
      content="At Smiligne, we believe that every smile and every skin deserves the finest care. Founded by renowned orthodontist and aesthetic expert Dr. Saranya Jay, our clinic offers advanced care in Dental Health, Aesthetic Cosmatology, TMJ, and Holistic Wellness — all under one roof."
    />
    <meta property="og:image" content="../assets/images/ogimage.jpg" />
    <meta property="og:url" content="https://smiligne.com/" />
    <!-- Fav Icon -->
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon" />
    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Afacad:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;display=swap"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
      rel="stylesheet"
    />
    <!-- Stylesheets -->
    <link href="../assets/css/font-awesome-all.css" rel="stylesheet" />
    <link href="../assets/css/flaticon.css" rel="stylesheet" />
    <link href="../assets/css/owl.css" rel="stylesheet" />
    <link href="../assets/css/bootstrap.css" rel="stylesheet" />
    <link href="../assets/css/jquery.fancybox.min.css" rel="stylesheet" />
    <link href="../assets/css/animate.css" rel="stylesheet" />
    <link href="../assets/css/nice-select.css" rel="stylesheet" />
    <link href="../assets/css/elpath.css" rel="stylesheet" />
    <link
      href="../assets/css/color/theme-color.css"
      id="jssDefault"
      rel="stylesheet"
    />
    <link href="../assets/css/switcher-style.css" rel="stylesheet" />
    <link href="../assets/css/odometer.css" rel="stylesheet" />
    <link href="../assets/css/rtl.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
      <link href="../assets/css/mystyle.css" rel="stylesheet" />
    <link href="../assets/css/module-css/page-title.css" rel="stylesheet" />
    <link href="../assets/css/module-css/contact.css" rel="stylesheet" />
    <link href="../assets/css/module-css/cta.css" rel="stylesheet" />
    <link href="../assets/css/responsive.css" rel="stylesheet" />
    <link rel="canonical" href="https://smiligne.com/contact" />
  </head>
  <!-- page wrapper -->
  <body>
    <div class="boxed_wrapper ltr">
      <!-- preloader -->
      <!-- <div class="loader-wrap">
        <div class="preloader"> -->
          <!-- <div class="preloader-close">close</div> -->
          <!-- <div id="handle-preloader" class="handle-preloader">
            <div class="animation-preloader">
              <div class="spinner"></div>
            </div>
          </div>
        </div>
      </div> -->
      <!-- preloader end --><!-- main header -->
      <header class="main-header header-style-two">
        <!-- header-lower -->
        <div class="header-lower">
          <div class="auto-container">
            <div class="outer-box">
              <div class="logo-box">
                <figure class="logo">
                  <a href="https://smiligne.com"
                    ><img src="../assets/images/logos/logo.jpg" alt=""
                  /></a>
                </figure>
              </div>
              <div class="menu-area">
                <!--Mobile Navigation Toggler-->
                <div class="mobile-nav-toggler">
                  <i class="icon-bar"></i><i class="icon-bar"></i
                  ><i class="icon-bar"></i>
                </div>
                <nav class="main-menu navbar-expand-md navbar-light clearfix">
                  <div
                    class="collapse navbar-collapse show clearfix"
                    id="navbarSupportedContent"
                  >
                    <ul class="navigation clearfix">
                      <li><a href="https://smiligne.com">Home</a></li>
                      <li><a href="../about">About Us</a></li>
                     <li class="nav-item dropdown">
                                       <a class="nav-link " href="../services" id="navbarDropdown"
                                          role="button"  aria-expanded="false">
                                       Services
                                       </a>
                                       <ul class="dropdown-menu" aria-labelledby="navbarDropdown" style="width: 330px;">
                                      <li><a class="dropdown-item" href="../services/dental-care">Dental Care</a></li>
                                       <li><a class="dropdown-item" href="../services/skin-aesthetics">Skin Aesthetics</a></li>
                                       <li><a class="dropdown-item" href="../services/tmj-therapy">TMJ Therapy</a></li>
                                       <li><a class="dropdown-item" href="../services/wellness">Wellness</a></li>
                                       </ul>
                                    </li>
                      <li><a href="../doctors">Doctors</a></li>
                      <li><a href="../transformation">Transformation</a></li>
                      <li><a href="../gallery">Gallery</a></li>
                      <li class="current">
                        <a href="../contact">Contact Us</a>
                      </li>
                    </ul>
                  </div>
                </nav>
                <div class="menu-right-content ml_30">
                  <div class="btn-box">
                    <a href="https://wa.me/+916235266111" class="theme-btn"
                      ><i class="fab fa-whatsapp"></i> Enquire Now</a
                    >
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
                  <a href="https://smiligne.com"
                    ><img src="../assets/images/logos/logo.jpg" alt=""
                  /></a>
                </figure>
              </div>
              <div class="menu-area">
                <nav class="main-menu clearfix">
                  <!--Keep This Empty / Menu will come through Javascript-->
                </nav>
              </div>
              <div class="menu-right-content">
                <div class="btn-box">
                  <a href="https://wa.me/+916235266111" class="theme-btn"
                    ><i class="fab fa-whatsapp"></i> Enquire Now</a
                  >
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
            <a href="https://smiligne.com"
              ><img src="../assets/images/logos/logo.jpg" alt="" title=""
            /></a>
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
                  target="blank"
                  ><span class="fab fa-facebook-square"></span
                ></a>
              </li>
              <li>
                <a
                  href="https://www.instagram.com/dr_saranya_jays_smiligne/"
                  target="blank"
                  ><span class="fab fa-instagram"></span
                ></a>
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
        <!-- page-title -->
        <section class="page-title centred">
          <div
            class="bg-layer"
            style="
              background-image: url(../assets/images/background/page-title.jpg);
            "
          ></div>
          <!-- <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-53.png);"></div> -->
          <div class="auto-container">
            <div class="content-box">
              <h2>Contact Us</h2>
              <ul class="bread-crumb">
                <li><a href="https://smiligne.com">Home</a></li>
                <li>-</li>
                <li>Contact Us</li>
              </ul>
            </div>
          </div>
        </section>
        <!-- page-title end --><!-- contact-info-section -->
        <section class="contact-info-section pt_120 pb_90 centred">
          <div class="auto-container">
            <div class="sec-title mb_70 sec-title-animation animation-style2">
              <span class="sub-title mb_20 title-animation">Contact Info</span>
              <h2 class="title-animation">Our Contact Details</h2>
            </div>
            <div class="row clearfix">
              <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                <div class="info-block-one">
                  <div class="inner-box">
                    <div class="icon-box">
                      <div class="r-hex">
                        <div class="r-hex-inner"></div>
                      </div>
                      <div class="icon"><i class="icon-69"></i></div>
                    </div>
                    <h3>Phone Number</h3>
                    <p><a href="tel:+916235266111">+91 6235266111</a></p>
                    <p><a href="tel:+917676689239">+91 7676689239</a></p>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                <div class="info-block-one">
                  <div class="inner-box">
                    <div class="icon-box">
                      <div class="r-hex">
                        <div class="r-hex-inner"></div>
                      </div>
                      <div class="icon"><i class="icon-67"></i></div>
                    </div>
                    <h3>Our Location</h3>
                    <p>
                      Dr Saranya Jay's Smiligne Dental & Skin Clinic<br />41/2097
                      - A2, First Floor, Chakkalakkal Arcade, Palarivattom
                      Bypass, Kochi -682028
                    </p>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-6 col-sm-12 info-block">
                <div class="info-block-one">
                  <div class="inner-box">
                    <div class="icon-box">
                      <div class="r-hex">
                        <div class="r-hex-inner"></div>
                      </div>
                      <div class="icon"><i class="icon-68"></i></div>
                    </div>
                    <h3>Email Address</h3>
                    <p>
                      <a href="mailto:info@smiligne.com">info@smiligne.com</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- contact-info-section end -->
        <div class=""></div>
        <!-- google-map-section -->
        <section class="pb_90">
          <div class="auto-container">
            <div class="row">
              <div class="col-md-6">
                <div class="map-inner">
                  <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.167299147528!2d76.313729!3d10.0030359!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b080dbdae6aaf9b%3A0x84bbf8da44a383b3!2sDr.%20Saranya%20Jay%E2%80%99s%20Smiligne%20Dental%20%26%20Skin%20Clinic!5e0!3m2!1sen!2sin!4v1757504054618!5m2!1sen!2sin"
                    width="100%"
                    height="535"
                    frameborder="0"
                    style="border: 0; width: 100%"
                    allowfullscreen=""
                    aria-hidden="false"
                    tabindex="0"
                  ></iframe>
                </div>
              </div>
              <div class="col-md-6" id="contact">
                <div
                  class="sec-title centred mb_70 sec-title-animation animation-style2"
                >
                  <span class="sub-title mb_20 title-animation"
                    >Send Message</span
                  >
                  <h2 class="title-animation">Get in Touch</h2>
                </div>
               <section id="contact-section">
  <div class="form-inner">
   <form id="contact-form">
  <div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
      <input type="text" id="name" name="name" placeholder="Your name" required />
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
      <input type="email" id="email" name="email" placeholder="Your email" required />
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
      <input type="text" id="phone" name="phone" placeholder="Phone Number" required />
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
      <textarea id="message" name="message" placeholder="Type message"></textarea>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn centred">
      <input type="submit" id="submit-btn" name="save" class="theme-btn" value="Submit" />
    </div>
  </div>

  <div id="status" style="margin-top:10px;"></div>
</form>
  </div>
</section>

                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- google-map-section end -->
      </main>
      <!-- main-content end --><!-- main-footer -->
      <footer class="main-footer alternat-2">
        <div
          class="bg-layer"
          style="background-image: url(../assets/images/background/footer-bg.jpg)"
        ></div>
        <div class="auto-container">
          <!-- <div class="footer-top"><div class="top-inner"><figure class="footer-logo"><img src="assets/images/logos/logo.jpg" alt=""></figure><ul class="footer-menu"><li><a href="index.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="research.html">Research</a></li><li><a href="faq.html">Faq’s</a></li><li><a href="contact.html">Contact Us</a></li></ul></div></div> -->
          <div class="widget-section">
            <div class="row clearfix">
              <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                <div class="footer-widget about-widget">
                  <img src="../assets/images/logos/logo.png" />
                </div>
              </div>
              <div
                class="col-lg-3 col-md-6 col-sm-6 col-xs-6 col-6 footer-column"
              >
                <div class="footer-widget links-widget ml_80">
                  <div class="widget-title">
                    <h3>Quick Link</h3>
                  </div>
                  <div class="widget-content">
                    <ul class="links-list clearfix">
                      <li><a href="../about">About Us</a></li>
                      <li><a href="../doctors">Doctors</a></li>
                      <li><a href="../transformation">Transformation</a></li>
                      <li><a href="../gallery">Gallery</a></li>
                      <li><a href="../contact">Contact</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div
                class="col-lg-2 col-md-6 col-sm-6 col-xs-6 col-6 footer-column"
              >
                <div class="footer-widget links-widget">
                  <div class="widget-title">
                    <h3>Services</h3>
                  </div>
                  <div class="widget-content">
                    <ul class="links-list clearfix">
                      <li><a href="../services">Dental</a></li>
                      <li><a href="../services">Skin</a></li>
                      <li><a href="../services">TMJ</a></li>
                      <li><a href="../services">Wellness</a></li>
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
                        <a href="#"
                          >Dr Saranya Jay's Smiligne Dental & Skin Clinic<br />41/2097
                          - A2, First Floor, Chakkalakkal Arcade, Palarivattom
                          Bypass, Kochi -682028</a
                        >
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
                    target="blank"
                    ><i class="fab fa-facebook-f"></i
                  ></a>
                </li>
                <li>
                  <a
                    href="https://www.instagram.com/dr_saranya_jays_smiligne/"
                    target="blank"
                    ><i class="fab fa-instagram"></i
                  ></a>
                </li>
                <li>
                  <a href="index.html"><i class="fab fa-youtube"></i></a>
                </li>
              </ul>
              <div class="copyright">
                <p>
                  Copyright &copy; <a href="index.html">Smiligne</a> | Powered
                  by
                  <a href="https://skepseis.in" target="_blank"
                    ><img
                      src="https://skepseis.in/img/logo-light.png"
                      style="width: 80px"
                  /></a>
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
      <a href="tel:+916235266111"
        ><button class="btn-floating phone pulse">
          <img src="https://i.imgur.com/FZuns9L.png" alt="Phone" /><span
            >Call Now</span
          >
        </button></a
      ><a
        href="https://api.whatsapp.com/send?phone=916235266111"
        target="_blank"
        ><button class="btn-floating whatsapp pulse">
          <img src="https://i.imgur.com/LBW2Lso.png" alt="WhatsApp" /><span
            >Send Message</span
          >
        </button></a
      ><a
        class="enquire-btn pulse"
        href="../contact#contact"
        role="button"
        aria-label="Enquire now"
        title="Enquire now"
        >Enquire now
      </a>
    </div>
    <!-- jequery plugins -->
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/owl.js"></script>
    <script src="../assets/js/wow.js"></script>
    <script src="../assets/js/validation.js"></script>
    <script src="../assets/js/jquery.fancybox.js"></script>
    <script src="../assets/js/appear.js"></script>
    <script src="../assets/js/isotope.js"></script>
    <script src="../assets/js/parallax-scroll.js"></script>
    <script src="../assets/js/jquery.nice-select.min.js"></script>
    <script src="../assets/js/jQuery.style.switcher.min.js"></script>
    <script src="../assets/js/language.js"></script>
    <script src="../assets/js/scrolltop.min.js"></script>
    <script src="../assets/js/gsap.js"></script>
    <script src="../assets/js/ScrollTrigger.js"></script>
    <script src="../assets/js/SplitText.js"></script>
    <script src="../assets/js/odometer.js"></script>
    <script src="../assets/js/particles.min.js"></script>
    <script src="../assets/js/particles-config.js"></script>
    <!-- main-js -->
    <script src="../assets/js/script.js"></script>
  </body>
  <!-- End of .page_wrapper -->
</html>
<?php if (!empty($statusMsg)): ?>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const contactSection = document.getElementById("contact-section");
    if (contactSection) {
      contactSection.scrollIntoView({ behavior: "smooth" });
    }
  });
</script>
<?php endif; ?>


<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('contact-form');
  const statusDiv = document.getElementById('status');
  const submitBtn = document.getElementById('submit-btn');

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    statusDiv.style.color = '';
    statusDiv.textContent = '';

    // Basic client-side check
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    if (!name || !email) {
      statusDiv.style.color = 'red';
      statusDiv.textContent = 'Please fill name and email.';
      return;
    }

    // Disable to prevent double submits
    submitBtn.disabled = true;
    submitBtn.value = 'Sending...';

    try {
      const formData = new FormData(form);

      const resp = await fetch('contact-submit.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });

      const data = await resp.json();

      if (resp.ok && data.status === 'success') {
        statusDiv.style.color = 'green';
        statusDiv.textContent = data.message || 'Message sent.';
        form.reset();
      } else {
        // handle errors (422, 500, 400 etc)
        statusDiv.style.color = 'red';
        statusDiv.textContent = data.message || 'An error occurred. Please try again.';
      }
    } catch (err) {
      statusDiv.style.color = 'red';
      statusDiv.textContent = 'Network error. Please check your connection and try again.';
      console.error('Contact form error:', err);
    } finally {
      submitBtn.disabled = false;
      submitBtn.value = 'Submit';
    }
  });
});
</script>
