<!-- ...::: Start Breadcrumb Section :::... -->
<div class="breadcrumb-section breadcrumb-bg">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="container text-center">
            <h2 class="title">Infrastructure</h2>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Infrastructure</li>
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

<!-- ...::: Start Essential Display Section :::... -->
<div class="essential-section section-inner-padding-200 section-fluid-185 section-inner-bg">
  <div class="box-wrapper">
    <div class="container-fluid">
      <div class="row">
        <main class="main">
          <?php
          $images = [
            $infrastructure->infra_image1,
            $infrastructure->infra_image2,
            $infrastructure->infra_image3,
            $infrastructure->infra_image4,
            $infrastructure->infra_image5,
            $infrastructure->infra_image6
          ];
          ?>

          <div class="container">
            <?php foreach ($images as $img): ?>
              <?php if (!empty($img)): ?>
                <div class="card">
                  <div class="card-image">
                    <a href="<?= base_url('uploads/' . $img); ?>"
                      data-fancybox="gallery"
                      data-caption="Infrastructure Image">

                      <img src="<?= base_url('uploads/' . $img); ?>"
                        alt="Infrastructure Image">
                    </a>
                  </div>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>

        </main>
      </div>
    </div>
  </div>
</div>
<!-- ...::: End Essential Display Section :::... -->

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