<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Parul Hospital Ivf</title>
  <!-- base:css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>vendors/datatables.net-bs4/dataTables.bootstrap4.css">


  <!-- inject:css -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>css/layout/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="https://www.parulhospitalivf.com/assets/images/parul.ico" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

  <style>
    /* --- Sidebar Section Heading Style --- */
    .nav-category {
      font-size: 10px;
      font-weight: 700;
      color: #c6d4e7ff;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 12px 25px 5px 25px;
      margin-top: 12px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Optional subtle line below heading */
    .nav-category::after {
      content: "";
      display: block;
      width: 40%;
      height: 1px;
      background: rgba(255, 255, 255, 0.1);
      margin-top: 6px;
    }

    /* --- Sidebar Menu hover / active --- */
    .sidebar .nav .nav-item .nav-link {
      color: #dbe4f0;
      border-radius: 6px;
      margin: 3px 10px;
      padding: 10px 20px;
      transition: all 0.2s ease;
    }

    .sidebar .nav .nav-item .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.1);
      color: #ffffff;
    }

    .sidebar .menu-icon {
      font-size: 16px;
      margin-right: 10px;
      opacity: 0.8;
    }

    .sidebar {

      color: #fff;
    }





    /* Sidebar link layout improved */
    .sidebar .nav .nav-item .nav-link.dropdown-toggle-custom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      color: #dbe4f0;
      border-radius: 6px;
      margin: 3px 10px;
      padding: 10px 20px;
      transition: all 0.2s ease;
    }

    /* Hover effect */
    .sidebar .nav .nav-item .nav-link.dropdown-toggle-custom:hover {
      background-color: rgba(255, 255, 255, 0.1);
      color: #ffffff;
    }

    /* Menu arrow animation */
    .menu-arrow {
      transition: transform 0.3s ease;
      opacity: 0.7;
    }

    /* When dropdown is open — rotate arrow */
    .nav-item .collapse.show+.menu-arrow,
    .nav-item .nav-link[aria-expanded="true"] .menu-arrow {
      transform: rotate(90deg);
      opacity: 1;
    }

    /* Optional: show subtle background to sub-menu */
    .sub-menu {
      background: rgba(255, 255, 255, 0.05);
      border-left: 2px solid #00bcd4;
      margin-left: 15px;
      border-radius: 4px;
      transition: all 0.2s ease;
    }

    /* Submenu link hover */
    .sub-menu .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
    }
  </style>
</head>

<body>
  <div class="container-scroller">
    <!-- partial:partials/_sidebar.html -->
    <nav class="sidebar sidebar-danger" id="sidebar">
      <div class="sidebar-content-wrapper sidebar-offcanvas">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="<?php echo base_url('admin/index'); ?>">
              <i class="ti-home menu-icon"></i>
              <span class="menu-title">Dashboard</span>
            </a>
          </li>

          <li class="nav-item nav-category">Doctors Section</li>
          <!-- Doctors Section Start -->
          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-doctors" aria-expanded="false" aria-controls="ui-doctors">
              <i class="ti-user menu-icon"></i>
              <span class="menu-title">Doctors</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-doctors">
              <ul class="nav flex-column sub-menu">
                <!-- <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/add_doctor'); ?>">Add Doctor</a>
                </li> -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/list_doctors'); ?>">List of Doctors</a>
                </li>
              </ul>
            </div>
          </li>


          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-doctor-degrees" aria-expanded="false" aria-controls="ui-doctor-degrees">
              <i class="ti-medall menu-icon"></i>
              <span class="menu-title">Doctor Degrees</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-doctor-degrees">
              <ul class="nav flex-column sub-menu">
                <!-- Add Degree -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/add_doctor_degree'); ?>">
                    Add Degree
                  </a>
                </li>

                <!-- List Degrees -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/list_doctor_degrees'); ?>">
                    List of Degrees
                  </a>
                </li>
              </ul>
            </div>
          </li>

          <!-- Doctors Section End -->

          <li class="nav-item nav-category">Home Section</li>

          <!-- Banners Section Start -->
          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-appsb" aria-expanded="false" aria-controls="ui-appsb">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Banners</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>
            <div class="collapse" id="ui-appsb">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('admin/get_all_banners'); ?>">List of Banners</a></li>
              </ul>
            </div>
          </li>


          <!-- Home About-us Section Start -->
          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-appau" aria-expanded="false" aria-controls="ui-appau">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">About Us</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-appau">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_about'); ?>">
                    List of About Us
                  </a>
                </li>
              </ul>
            </div>
          </li>


          <!-- 🔹 Fertility Center Section -->
          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-fertility" aria-expanded="false" aria-controls="ui-fertility">
              <i class="ti-heart menu-icon"></i>
              <span class="menu-title">Fertility Center</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-fertility">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/show_fertility_center'); ?>">
                    List of Fertility Center
                  </a>
                </li>

              </ul>
            </div>
          </li>



          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-fertility-services" aria-expanded="false" aria-controls="ui-fertility-services">
              <i class="ti-gallery menu-icon"></i>
              <span class="menu-title">Fertility Center Services</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-fertility-services">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/add_fertility_center_services'); ?>">
                    Add Fertility Center Service
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/show_fertility_center_services'); ?>">
                    Show Fertility Center Services
                  </a>
                </li>

              </ul>
            </div>
          </li>






          <!-- Home Patient Guide Section Start -->
          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-apppg" aria-expanded="false" aria-controls="ui-apppg">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Patient Guide</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-apppg">
              <ul class="nav flex-column sub-menu">

                <!-- ✅ List Page -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_patient_guide'); ?>">
                    List of Patient Guide
                  </a>
                </li>
              </ul>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse" href="#ui-homeinfo" aria-expanded="false" aria-controls="ui-homeinfo">
              <i class="ti-image menu-icon"></i>
              <span class="menu-title">Home Info Sections</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-homeinfo">
              <ul class="nav flex-column sub-menu">

                <!-- Section One -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/show_section_one'); ?>">
                    Section One
                  </a>
                </li>

                <!-- Section Two -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/show_section_two'); ?>">
                    Section Two
                  </a>
                </li>

                <!-- Section Three -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/show_section_three'); ?>">
                    Section Three
                  </a>
                </li>

              </ul>
            </div>
          </li>


          <li class="nav-item nav-category">about Section</li>


          <!-- 🔹 About Us Section -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-about" aria-expanded="false" aria-controls="ui-about">
              <i class="ti-info-alt menu-icon"></i>
              <span class="menu-title">About Us</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-about">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_about_us'); ?>">
                    List of About Us
                  </a>
                </li>
              </ul>
            </div>
          </li>

          <!-- 🔹  Why Parul Hospital Section -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-why" aria-expanded="false" aria-controls="ui-why">
              <i class="ti-light-bulb menu-icon"></i>
              <span class="menu-title">Why Parul Hospital</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-why">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_why_parul_hospital'); ?>">
                    List of Why Parul Hospital
                  </a>
                </li>
              </ul>
            </div>
          </li>


          <!-- 🔹 Our Mission Section -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-mission" aria-expanded="false" aria-controls="ui-mission">
              <i class="ti-flag menu-icon"></i>
              <span class="menu-title">Our Mission</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-mission">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_our_mission'); ?>">
                    List of Our Mission
                  </a>
                </li>
              </ul>
            </div>
          </li>

          <!-- 🔹 Our Vision Section -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-vision" aria-expanded="false" aria-controls="ui-vision">
              <i class="ti-eye menu-icon"></i>
              <span class="menu-title">Our Vision</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-vision">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_our_vision'); ?>">
                    List of Our Vision
                  </a>
                </li>
              </ul>
            </div>
          </li>


          <!-- 🔹 Video Gallery Section -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-video" aria-expanded="false" aria-controls="ui-video">
              <i class="ti-video-camera menu-icon"></i>
              <span class="menu-title">Video Gallery</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>

            <div class="collapse" id="ui-video">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_videos'); ?>">
                    List of Videos
                  </a>
                </li>

              </ul>
            </div>
          </li>



          <li class="nav-item nav-category">Infrastructure section</li>

          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse"
              href="#ui-infrastructure" aria-expanded="false" aria-controls="ui-infrastructure">
              <i class="ti-home menu-icon"></i>
              <span class="menu-title">Infrastructure</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-infrastructure">
              <ul class="nav flex-column sub-menu">


                <!-- Show Infrastructure -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/get_all_infrastructure'); ?>">
                    Show Infrastructure
                  </a>
                </li>

              </ul>
            </div>
          </li>




          <li class="nav-item nav-category">services section</li>


          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse"
              href="#ui-service-title" aria-expanded="false" aria-controls="ui-service-title">
              <i class="ti-gallery menu-icon"></i>
              <span class="menu-title">Service Title</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-service-title">
              <ul class="nav flex-column sub-menu">

                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/show_service_title'); ?>">
                    Show Service Title
                  </a>
                </li>

              </ul>
            </div>
          </li>



          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse"
              href="#ui-our-services" aria-expanded="false" aria-controls="ui-our-services">
              <i class="ti-layers-alt menu-icon"></i>
              <span class="menu-title">Our Services</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-our-services">
              <ul class="nav flex-column sub-menu">

                <!-- Add Service -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/add_service'); ?>">
                    Add Service
                  </a>
                </li>

                <!-- Show Services -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/get_all_service'); ?>">
                    Show Services
                  </a>
                </li>

              </ul>
            </div>
          </li>




          <li class="nav-item nav-category">For Patient section</li>

          <!-- 🔹 For Patient Menu -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-forpatient" aria-expanded="false" aria-controls="ui-forpatient">
              <i class="ti-user menu-icon"></i>
              <span class="menu-title">For Patient</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>

            <div class="collapse" id="ui-forpatient">
              <ul class="nav flex-column sub-menu">

                <!-- 🔸 Show all 3 sections -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_patient_list'); ?>">
                    Show For Patient Sections
                  </a>
                </li>

                <!-- 🔸 Pregnancy Stages -->
                <li class="nav-item">
                  <a class="nav-link" href="<?php echo base_url('admin/get_all_stages'); ?>">
                    Pregnancy Stages
                  </a>
                </li>

              </ul>
            </div>
          </li>



          <!-- CONTACT US Heading -->
          <li class="nav-item nav-category">Contact section</li>

          <!-- Contact Menu -->
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-contact" aria-expanded="false" aria-controls="ui-contact">
              <i class="ti-headphone-alt menu-icon"></i>
              <span class="menu-title">Contact Us</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>

            <div class="collapse" id="ui-contact">
              <ul class="nav flex-column sub-menu">

                <!-- Contact Info -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/contact_info'); ?>">
                    Contact Information
                  </a>
                </li>

                <!-- Opening Hours -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/opening_hours'); ?>">
                    Opening Hours
                  </a>
                </li>

                <!-- Form Submissions -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/show_contact_queries'); ?>">
                    Contact Form Queries
                  </a>
                </li>

              </ul>
            </div>
          </li>


          <li class="nav-item nav-category">Blog section</li>

          <li class="nav-item">
            <a class="nav-link dropdown-toggle-custom" data-toggle="collapse"
              href="#ui-blog" aria-expanded="false" aria-controls="ui-blog">
              <i class="ti-write menu-icon"></i>
              <span class="menu-title">Blog</span>
              <i class="ti-angle-right menu-arrow rotate-icon"></i>
            </a>

            <div class="collapse" id="ui-blog">
              <ul class="nav flex-column sub-menu">

                <!-- Add Blog -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/create_blog'); ?>">
                    Add Blog
                  </a>
                </li>

                <!-- Show All Blogs -->
                <li class="nav-item">
                  <a class="nav-link" href="<?= base_url('admin/get_all_blogs'); ?>">
                    Show Blogs
                  </a>
                </li>

              </ul>
            </div>
          </li>


          <li class="nav-item nav-category">Appointments section</li>

          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/appointments'); ?>">
              <i class="ti-calendar menu-icon"></i>
              <span class="menu-title">Appointments</span>
            </a>
          </li>




          <!--<li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-aps" aria-expanded="false" aria-controls="ui-aps">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Portfolio Category</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-aps">
              <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/add_category'); ?>"> Add Category </a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/get_all_category'); ?>"> List of Category </a></li>
              </ul>
            </div>
          </li>-->
          <!-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-apsa" aria-expanded="false" aria-controls="ui-appsa">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Portfolio </span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-apsa">
              <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/add_portfolio'); ?>"> Add Portfolio  </a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/get_all_portfolio'); ?>"> List of Portfolio </a></li>
              </ul>
            </div>
          </li>-->
          <!--<li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-appsbcc" aria-expanded="false" aria-controls="ui-appsbcc">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Logo</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-appsbcc">
              <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/add_logo'); ?>"> Add Logos </a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/get_all_logos'); ?>"> List of Logos </a></li>
              </ul>
            </div>
          </li>-->
          <!--<li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-apd" aria-expanded="false" aria-controls="ui-apd">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Testimonial</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-apd">
              <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/create_testimonial'); ?>"> Add Testimonial </a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/get_all_testimonial'); ?>"> List of Testimonial </a></li>
              </ul>
            </div>
          </li>-->
          <!-- <li class="nav-item">
            <a class="nav-link" href="<?php echo base_url('admin/metatag'); ?>">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Metatag</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?php echo base_url('admin/get_all_services'); ?>">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Services</span>
            </a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="<?php echo base_url('admin/get_all_solution'); ?>">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Solution</span>
            </a>
          </li>-->

          <!-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-appsc" aria-expanded="false" aria-controls="ui-apps">
              <i class="ti-layout menu-icon"></i>
              <span class="menu-title">Recepies</span>
              <i class="ti-angle-down menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-appsc">
              <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/create_recipe'); ?>"> Add Recepies </a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('admin/get_all_recepies'); ?>"> List Of Recepies </a></li>
              </ul>
            </div>
          </li> -->

        </ul>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar p-0 d-flex flex-row">
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="ti-align-left"></span>
          </button>
          <div class="navbar-brand-wrapper d-flex align-items-center justify-content-center">

          </div>
          <ul class="navbar-nav navbar-nav-right ml-auto">
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link" href="#" data-toggle="dropdown" id="profileDropdown">
                <img src="<?php echo base_url(); ?>uploads/<?php
                                                            $id = $this->session->userdata('aid');
                                                            $profile_img = $this->db->get_where('admin', array('id' => $id), 1)->row();
                                                            echo $profile_img->img; ?>" alt="profile" />
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="<?php echo base_url('admin/admin_profile'); ?>">
                  <i class="ti-settings text-primary"></i>
                  Settings
                </a>
                <a class="dropdown-item" href="<?php echo base_url('admin/change_password'); ?>">
                  <i class="ti-settings text-primary"></i>
                  Change Password
                </a>
                <a class="dropdown-item" href="<?php echo base_url('admin/logout'); ?>">
                  <i class="ti-new-window text-primary"></i>
                  Logout
                </a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="ti-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->