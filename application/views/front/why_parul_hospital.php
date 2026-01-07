<!-- ...::: Start Breadcrumb Section :::... -->
<div class="breadcrumb-section breadcrumb-bg">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="container text-center">
            <h2 class="title">Why Parul Hospital?</h2>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Why Parul Hospital?</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Start Breadcrumb Shape -->
  <div class="breadcrumb-shape breadcrumb-shape-outline breadcrumb-shape-outline-1 animate-zoom-in-out"></div>
  <div class="breadcrumb-shape breadcrumb-shape-outline breadcrumb-shape-outline-2 animate-zoom-in-out"></div>
  <div class="breadcrumb-shape breadcrumb-shape-outline breadcrumb-shape-outline-3 animate-zoom-in-out"></div>
  <div class="breadcrumb-shape breadcrumb-shape-outline breadcrumb-shape-outline-4 animate-zoom-in-out"></div>
  <div class="breadcrumb-shape breadcrumb-shape-fill breadcrumb-shape-fill-1 animate-zoom-in-out"></div>
  <div class="breadcrumb-shape breadcrumb-shape-fill breadcrumb-shape-fill-2 animate-zoom-in-out"></div>
  <!-- End Breadcrumb Shape -->
</div>
<!-- ...::: End Breadcrumb Section :::... -->

<!-- ...::: Start Service Display Section :::... -->
<div class="service-display-section section-top-gap-50 section-fluid-185">
  <div class="box-wrapper section-inner-padding-145 section-inner-bg container-border-radius" style="margin-top:-100px;">
    <div class="container">
      <div class="row align-items-center justify-content-xl-evenly justify-content-xxl-between">
        <div class="col-xl-5 col-lg-5">
          <!-- Start Section Content -->
          <div class="secton-content">
            <span class="section-tag">Why Parul Hospital</span>
            <h2 class="section-title">
              <span class="title-bold"> <?= $why_parul->section_title ?></span>
              <!-- <span class="title-normal">after your pregnancy is very important.</span> -->
            </h2>
            <p style="text-align:justify;"><?= $why_parul->section_description ?></p>
          </div>
          <!-- End Section Content -->
        </div>
        <div class="col-xl-6 col-lg-7">
          <!-- Start Service Display List -->
          <div class="service-display-list">
            <ul class="list-item">
              <!-- Start Single Service List -->
              <li>
                <a href="javascript:void(0)">
                  <div class="icon-image"><img src="<?php echo base_url(); ?>assets/images/icons/01.png" alt=""></div>
                  <div class="text"><?= $why_parul->point_1 ?></div>
                </a>
              </li>
              <!-- End Single Service List -->
              <!-- Start Single Service List -->
              <li>
                <a href="javascript:void(0)">
                  <div class="icon-image"><img src="<?php echo base_url(); ?>assets/images/icons/02.png" alt=""></div>
                  <div class="text"><?= $why_parul->point_2 ?></div>
                </a>
              </li>
              <!-- End Single Service List -->
              <!-- Start Single Service List -->
              <li>
                <a href="javascript:void(0)">
                  <div class="icon-image"><img src="<?php echo base_url(); ?>assets/images/icons/03.png" alt=""></div>
                  <div class="text"><?= $why_parul->point_3 ?></div>
                </a>
              </li>
              <!-- End Single Service List -->
              <!-- Start Single Service List -->
              <li>
                <a href="javascript:void(0)">
                  <div class="icon-image"><img src="<?php echo base_url(); ?>assets/images/icons/05.png" alt=""></div>
                  <div class="text"><?= $why_parul->point_4 ?></div>
                </a>
              </li>
              <!-- End Single Service List -->
            </ul>
          </div>
          <!-- End Service Display List -->
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ...::: End Service Display Section :::... -->

<!-- ...::: Start Contat Banner Display Section :::... -->
<div class="contact-banner-display-section section-top-gap-50">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <!-- Start Contact Banner Area -->
          <div class="contact-banner-area">
            <div class="content">
              <h3 class="title"><?= $home_info_section_three->heading ?><br>
                <span><?= $home_info_section_three->subheading ?></span>
              </h3>
              <a href="<?php echo base_url('contact-us'); ?>" class="btn btn-lg btn-default btn-animate icon-space-left"><span>Contact Us <i
                    class="icofont-double-right"></i></span></a>
            </div>
            <div class="image-1">
              <img class="img-fluid animate-left-right" src="<?php echo base_url('uploads/' . $home_info_section_three->image_right); ?>"
                alt="">
            </div>
            <div class="image-2">
              <img src="<?php echo base_url('uploads/' . $home_info_section_three->image_left); ?>" alt="">
            </div>
          </div>
          <!-- End Contact Banner Area -->
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ...::: End Contat Banner Display Section :::... -->