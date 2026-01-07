<?php

error_reporting(0);

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Parul Womens’ Hospital is state of art Center which was established in 2015 to help women seek best medical care.We offer complete basket of Obstetric , Gynaec and Fertility treatment to fulfill the needs of women and couples of all age groups.">
  <meta name="keywords" content="best ivf treatment in Ahmedabad,infertility center Ahmedabad,top ivf center,fertility ivf center,women's health center,women health care center,womens hospital ivf center in Ahmedabad,ivf pregnancy,pregnancy care,pregnancy care center,ivf treatment,ivf fertility center,infertility centers,ivf treatment cost,fertility clinic near me,ivf near me">
  <meta name="author" content="Parul Hospital">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Parul Women’s Hospital & IVF Center</title>

  <meta property="og:url" content="https://www.parulhospitalivf.com/" />
  <meta property="og:type" content="website" />
  <meta property="og:description" content="Parul Womens’ Hospital is state of art Center which was established in 2015 to help women seek best medical care.We offer complete basket of Obstetric , Gynaec and Fertility treatment to fulfill the needs of women and couples of all age groups." />
  <meta property="og:image" content="<?php echo base_url(); ?>assets/images/parul.ico" />

  <meta name="geo.placename" content="Ahmedabad">
  <meta name="geo.position" content="23.082756;72.5306104">
  <meta name="geo.region" content="IN">

  <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <link rel="canonical" href="https://parulhospitalivf.com/">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="Parul Women’s Hospital & IVF Center">
  <meta property="og:site_name" content="Parul Women’s Hospital & IVF Center">
  <meta property="og:image:secure_url" content="https://www.parulhospitalivf.com/assets/images/logo/logo.png">
  <meta property="og:image:width" content="1024">
  <meta property="og:image:height" content="394">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:description" content="Parul Womens’ Hospital is state of art Center which was established in 2015 to help women seek best medical care.We offer complete basket of Obstetric , Gynaec and Fertility treatment to fulfill the needs of women and couples of all age groups.">
  <meta name="twitter:title" content="Parul Women’s Hospital & IVF Center">
  <meta name="twitter:image" content="https://www.parulhospitalivf.com/assets/images/logo/logo.png">
  <!-- / Yoast SEO Premium plugin. -->
  <meta name="google-site-verification" content="CGA4mGxx1d2672VDt2yheK8op-QN2bKrh-tNpUlk_DA" />


  <link rel="dns-prefetch" href="//maps.google.com">
  <link rel="dns-prefetch" href="//www.google.com">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="dns-prefetch" href="//s.w.org">
  <link href="https://fonts.gstatic.com" crossorigin="" rel="preconnect">
  <meta name="msapplication-TileImage" content="https://www.parulhospitalivf.com/assets/images/logo/logo.png">

  <!-- ::::::::::::::Favicon icon::::::::::::::-->
  <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/parul.ico" type="image/png">

  <!-- ::::::::::::::All CSS Files here :::::::::::::: -->
  <!-- Vendor CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/vendor/icofont.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/vendor/jquery-ui.min.css">

  <!-- Plugin CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins/swiper-bundle.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins/animate.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins/venobox.min.css">

  <!-- Main CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
  <!-- Use the minified version files listed below for better performance and remove the files listed above -->
  <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/vendor/vendor.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/plugins/plugins.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/style.min.css"> -->
</head>

<body>

  <main class="main-wrapper">

    <!-- .....:::::: Start Header Section :::::.... -->
    <header class="header-section sticky-header d-none d-xl-block section-fluid-185">
      <div class="header-wrapper">
        <div class="container-fluid">
          <div class="row justify-content-between align-items-center">
            <div class="col-auto">
              <!-- Start Header Logo -->
              <a href="<?php echo base_url(); ?>" class="header-logo">
                <img src="<?php echo base_url(); ?>assets/images/logo/logo.png" alt="Parul Women’s Hospital & IVF Center" style="width: 200px;">
              </a>
              <!-- End Header Logo -->
            </div>
            <div class="col-auto d-flex align-items-center">
              <!-- Start Header Menu -->
              <ul class="header-nav">
                <li><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="has-dropdown">
                  <a href="javascript:void(0)">About Us</a>
                  <ul class="submenu">
                    <li><a href="<?php echo base_url('about-us'); ?>">About Us</a></li>
                    <li><a href="<?php echo base_url('why-parul-hospital'); ?>">Why Parul Hospital?</a></li>
                    <li><a href="<?php echo base_url('our-mission-vision'); ?>">Our Mission/Vision</a></li>
                  </ul>
                </li>
                <li><a href="<?php echo base_url('infrastructure'); ?>">Infrastructure</a></li>

                <?php
                $our_services = $this->db->get('our_services')->result();
                ?>

                <li class="has-dropdown">
                  <a href="javascript:void(0)">Services</a>
                  <ul class="submenu">
                    <?php foreach ($our_services as $service): ?>
                      <li>
                        <a href="<?php echo base_url('services/' . $service->id); ?>#services-section">
                          <?php echo $service->service_name; ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </li>



                <li><a href="<?php echo base_url('patient'); ?>">For Patient</a></li>
                <li><a href="<?php echo base_url('blog'); ?>">Blog</a></li>
                <li><a href="<?php echo base_url('contact-us'); ?>">Contact</a></li>
              </ul>
              <!-- End Header Menu -->
              <div class="header-btn-link text-end">
                <a href="<?php echo base_url('appoinment'); ?>" class="btn btn-lg btn-default-outline-alt btn-animate"><span>Book
                    Appoinment</span></a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </header>
    <!-- .....:::::: End Header Section :::::.... -->

    <!-- .....:::::: Start Mobile Header Section :::::.... -->
    <div class="mobile-header d-block d-xl-none">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col">
            <div class="mobile-logo">
              <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo.png" alt="" style="width: 125px;background: #ffffffcf;padding: 7px;"></a>
            </div>
          </div>
          <div class="col">
            <div class="mobile-action-link text-end">
              <a href="#mobile-menu-offcanvas" class="offcanvas-toggle offside-menu"><i
                  class="icofont-navigation-menu"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- .....:::::: Start MobileHeader Section :::::.... -->

    <!--  Start Offcanvas Mobile Menu Section -->
    <div id="mobile-menu-offcanvas" class="offcanvas offcanvas-rightside offcanvas-mobile-menu-section">
      <!-- Start Offcanvas Header -->
      <div class="offcanvas-header text-right">
        <button class="offcanvas-close"><i class="icofont-close-line"></i></button>
      </div> <!-- End Offcanvas Header -->
      <!-- Start Offcanvas Mobile Menu Wrapper -->
      <div class="offcanvas-mobile-menu-wrapper">
        <!-- Start Mobile Menu  -->
        <div class="mobile-menu-bottom">
          <!-- Start Mobile Menu Nav -->
          <div class="offcanvas-menu">
            <ul>
              <li><a href="<?php echo base_url(); ?>"><span>Home</span></a></li>
              <li>
                <a href="javascript:void(0)">About Us</a>
                <ul class="mobile-sub-menu">
                  <li><a href="<?php echo base_url('about-us'); ?>">About Us</a></li>
                  <li><a href="<?php echo base_url('why-parul-hospital'); ?>">Why Parul Hospital?</a></li>
                  <li><a href="<?php echo base_url('our-mission-vision'); ?>">Our Mission/Vision</a></li>
                </ul>
              </li>
              <li><a href="<?php echo base_url('infrastructure'); ?>">Infrastructure</a></li>
              <li><a href="<?php echo base_url('ivf-treatment'); ?>">IVF Treatment</a></li>
              <li><a href="<?php echo base_url('patient'); ?>">For Patient</a></li>
              <li><a href="<?php echo base_url('contact-us'); ?>">Contact</a></li>
              <li><a href="<?php echo base_url('appoinment'); ?>"><span>Book
                    Appoinment</span></a></li>
            </ul>
          </div> <!-- End Mobile Menu Nav -->
        </div> <!-- End Mobile Menu -->

        <!-- Start Mobile contact Info -->
        <div class="mobile-contact-info text-center">
          <ul class="social-link">
            <li><a target="_blank" href="https://www.facebook.com/parulivfhospital"><i class="icofont-facebook"></i></a>
            </li>
            <li><a target="_blank" href="https://www.instagram.com/parulhospital/"><i class="icofont-instagram"></i></a>
            </li>
          </ul>
        </div>
        <!-- End Mobile contact Info -->

      </div> <!-- End Offcanvas Mobile Menu Wrapper -->
    </div>
    <!-- ...:::: End Offcanvas Mobile Menu Section:::... -->

    <!-- Offcanvas Overlay -->
    <div class="offcanvas-overlay"></div>