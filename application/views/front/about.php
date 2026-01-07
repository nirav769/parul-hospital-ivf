<style>
  .team-grid {
    text-align: center;
  }

  .team-grid h4 {
    font-size: 25px;
    color: #000;
    font-weight: 600;
    margin: 40px 0 0px;
  }

  .team-grid p {
    color: #777;
    font-size: 1em;
    text-align: justify;
  }

  .social-nav li {
    display: inline-block;
  }

  .social-nav a {
    display: inline-block;
    float: none;
    width: 30px;
    height: 30px;
    text-decoration: none;
    cursor: pointer;
    text-align: center;
    line-height: 30px;
    background: #000;
    position: relative;
    -webkit-transition: 0.5s;
    -moz-transition: 0.5s;
    -o-transition: 0.5s;
    transition: 0.5s;
  }

  .model-3d-0 a {
    background: #5c5b5b;
    -webkit-transform-style: preserve-3d;
    -moz-transform-style: preserve-3d;
    -ms-transform-style: preserve-3d;
    -o-transform-style: preserve-3d;
    transform-style: preserve-3d;
  }

  .model-3d-0 .front,
  .model-3d-0 .back {
    width: 30px;
    height: 30px;
    font-size: 1em;
    color: #fff;
    background: #faad81;
    position: absolute;
    top: 0;
    left: 0;
    -webkit-transform: translateZ(18px);
    -moz-transform: translateZ(18px);
    -ms-transform: translateZ(18px);
    -o-transform: translateZ(18px);
    transform: translateZ(18px);
    -webkit-backface-visibility: visible;
    -moz-backface-visibility: visible;
    -ms-backface-visibility: visible;
    -o-backface-visibility: visible;
    backface-visibility: visible;
  }

  .model-3d-0 .back {
    font-size: 1em;
    color: #fff;
    -webkit-transform: rotateX(90deg) translateZ(18px);
    -moz-transform: rotateX(90deg) translateZ(18px);
    -ms-transform: rotateX(90deg) translateZ(18px);
    -o-transform: rotateX(90deg) translateZ(18px);
    transform: rotateX(90deg) translateZ(18px);
    -webkit-backface-visibility: hidden;
    -moz-backface-visibility: hidden;
    -ms-backface-visibility: hidden;
    -o-backface-visibility: hidden;
    backface-visibility: hidden;
  }

  .twitter .back,
  .facebook .back,
  .instagram .back,
  .pinterest .back {
    background: #81cdfa;
  }

  .model-3d-0 a:hover {
    -webkit-transform: rotateX(-90deg);
    -moz-transform: rotateX(-90deg);
    -ms-transform: rotateX(-90deg);
    -o-transform: rotateX(-90deg);
    transform: rotateX(-90deg);
  }

  .model-3d-0 a:hover .back {
    -webkit-backface-visibility: visible;
    -moz-backface-visibility: visible;
    -ms-backface-visibility: visible;
    -o-backface-visibility: visible;
    backface-visibility: visible;
  }

  .stack img {
    width: 100%;
    height: auto;
    vertical-align: bottom;
    border: 10px solid #fff;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -o-border-radius: 3px;
    -ms-border-radius: 3px;
    -moz-border-radius: 3px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    -o-box-sizing: border-box;
    -ms-box-sizing: border-box;
    -webkit-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -moz-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -o-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -ms-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
  }

  .stack:last-of-type {
    margin-right: 0;
  }

  /* Third stack example (One stack element rotated in the opposite direction) */

  .stack.twisted:before {
    -webkit-transform: rotate(4deg);
    -moz-transform: rotate(4deg);
    transform: rotate(4deg);
    -moz-transform: rotate(4deg);
    -o-transform: rotate(4deg);
  }

  .stack.twisted:after {
    -webkit-transform: rotate(-4deg);
    -moz-transform: rotate(-4deg);
    transform: rotate(-4deg);
    -ms-transform: rotate(-4deg);
    -o-transform: rotate(-4deg);
  }

  /* Reset all rotations on hover */

  .stack:hover:before,
  .stack:hover:after,
  .team-grid:hover .stack:before,
  .team-grid:hover .stack:after {
    -webkit-transform: rotate(0deg);
    -moz-transform: rotate(0deg);
    transform: rotate(0deg);
    -o-transform: rotate(0deg);
    -ms-transform: rotate(0deg);
  }

  /* Stacks creted by the use of generated content */

  .stack:before,
  .stack:after {
    content: "";
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -o-border-radius: 3px;
    -ms-border-radius: 3px;
    -moz-border-radius: 3px;
    width: 100%;
    height: 100%;
    position: absolute;
    border: 10px solid #fff;
    left: 0;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    -ms-box-sizing: border-box;
    -o-box-sizing: border-box;
    -webkit-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -moz-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -ms-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -o-box-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
    -webkit-transition: 0.3s all ease-out;
    -moz-transition: 0.3s all ease-out;
    transition: 0.3s all ease-out;
    -o-transition: 0.3s all ease-out;
    -ms-transition: 0.3s all ease-out;
  }

  .stack:before {
    top: 4px;
    z-index: -10;
  }

  /* 1st element in stack (behind image) */

  .stack:after {
    top: 8px;
    z-index: -20;
  }

  /* 2nd element in stack (behind image) */

  .stack {
    float: none;
    width: 50%;
    margin: 3% 0% 8% 25%;
    position: relative;
    z-index: 1;
  }

  /*-- //Team --*/
</style>
<!-- ...::: Start Breadcrumb Section :::... -->
<div class="breadcrumb-section breadcrumb-bg">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="container text-center">
            <h2 class="title">About Us</h2>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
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

<!-- ...::: Start Experience Display Section :::... -->
<div class="experience-display-section section-top-gap-50 section-fluid-185 about style-2">
  <div class="box-wrapper section-inner-padding-145 section-inner-bg container-border-radius">
    <div class="container">
      <div class="row align-items-center flex-lg-row-reverse" style="margin-top:-100px;">
        <div class="col-xl-6 col-lg-7">
          <!-- Start Service Display List -->
          <div class="about-right-part">
            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_1); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Testing</p>
                </div>
              </div>
            </div>


            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_2); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Meditation</p>
                </div>
              </div>
            </div>
            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_3); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Cleanliness</p>
                </div>
              </div>
            </div>
            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_4); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Child Care</p>
                </div>
              </div>
            </div>
            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_5); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Activities</p>
                </div>
              </div>
            </div>
            <div class="about-list">
              <div class="about-item">
                <div class="about-thumb">
                  <img src="<?php echo base_url('uploads/' . $about->icon_6); ?>" alt="about-icon">
                </div>
                <div class="about-content">
                  <p>Consultancy</p>
                </div>
              </div>
            </div>
          </div>

          <!-- End Service Display List -->
        </div>
        <div class="col-xl-6 col-lg-5">
          <!-- Start Section Content -->
          <div class="secton-content">
            <h2 class="section-title">
              <span class="title-bold"><?= $about->about_us_title ?> </span>
              <!-- <span class="title-normal">fertility & IVF center.</span> -->
            </h2>
            <p><?= $about->about_us_description ?></p>
          </div>
          <!-- End Section Content -->
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ...::: End Experience Display Section :::... -->


<!-- ...::: Start Doctors Team Display Section :::... -->
<div id="doctors-team" class="doctors-team-display section-inner-padding-200 pos-relative overflow-hidden section-top-gap-50" style="background: #f6faff;">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <!-- Start Section Content -->
          <div class="secton-content section-shape text-center" style="margin-top:-100px;">
            <span class="section-tag">Parul Women’s Hospital & IVF Center Doctor’s</span>
            <h2 class="section-title">
              <span class="title-bold">Who We Are</span>
              <br>
              <span class="title-normal">Meet Our Professional Doctors</span>
            </h2>
          </div>
          <!-- End Section Content -->
        </div>
      </div>
      <!-- Start Doctors Team Area -->
      <div class="team-section doctors-team-area section-top-gap-150">
        <div class="row">
          <div class="col-12">
            <div class="section-wrapper">
              <!-- Start Doctors Team Area -->
              <div class="team-section doctors-team-area ">
                <div class="team" id="team">
                  <div class="container">
                    <div class="team-grids row">

                      <?php foreach ($doctors as $doctor): ?>
                        <div class="col-md-6 team-grid">
                          <div class="pic">
                            <div class="stack twisted">
                              <img src="<?= base_url('uploads/' . $doctor->image); ?>" alt="" class="img-responsive">
                            </div>
                          </div>

                          <h4><?= $doctor->name ?></h4>
                          <span class="member-dagi"><?= $doctor->designation ?></span>

                          <p class="member-details"><?= $doctor->description ?></p>

                          <!-- Degrees -->
                          <ul class="lab-ul">
                            <li><span><strong>Degrees</strong></span>: <br></li>

                            <?php
                            $degrees = $this->Dream_model->get_doctor_degrees($doctor->id);
                            foreach ($degrees as $deg): ?>
                              <li><?= $deg->degree; ?></li>
                            <?php endforeach; ?>
                          </ul>

                        </div>
                      <?php endforeach; ?>

                      <div class="clearfix"></div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- End Doctors Team Area -->
            </div>
          </div>
        </div>
      </div>
      <!-- End Doctors Team Area -->
    </div>
    <!-- Start Doctor Shape -->
    <div class="doctor-shape doctor-shape-1"></div>
    <div class="doctor-shape doctor-shape-2"></div>
    <div class="doctor-shape doctor-shape-3"></div>
    <div class="doctor-shape doctor-shape-4"></div>
    <!-- End Doctor Shape -->
  </div>
</div>
<!-- ...::: End Doctors Team Display Section :::... -->

<!-- ...::: Start Essential Display Section :::... -->
<div class="essential-section section-top-gap-200 section-fluid-185">
  <div class="box-wrapper">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <!-- Start Section Content -->
          <div class="secton-content section-shape text-center">
            <span class="section-tag">Parul Women’s Hospital & IVF Center </span>
            <h2 class="section-title">
              <span class="title-bold">Video Gallery</span>
            </h2>
          </div>
          <!-- End Section Content -->
        </div>
      </div>
      <div class="row">
        <!-- Start Booking Area -->
        <div class="booking-display-section section-fluid-100">
          <div class="row">
            <div
              class="col-12 d-flex flex-md-row-reverse flex-column-reverse justify-content-between align-items-center">
              <!-- Start Book Form -->
              <?php
              function getYoutubeID($url)
              {

                // 1. watch?v=xxxx
                if (preg_match('/v=([^&]+)/', $url, $m)) {
                  return $m[1];
                }

                // 2. youtu.be/xxxx
                if (preg_match('/youtu\.be\/([^?]+)/', $url, $m)) {
                  return $m[1];
                }

                // 3. youtube.com/embed/xxxx
                if (preg_match('/embed\/([^?]+)/', $url, $m)) {
                  return $m[1];
                }

                // 4. youtube.com/shorts/xxxx
                if (preg_match('/shorts\/([^?]+)/', $url, $m)) {
                  return $m[1];
                }

                return ""; // Not found
              }
              ?>

              <div class="book-form-1 ml-135 videogl" style="margin-top: 50px;">

                <?php foreach ($video_gallery as $v): ?>
                  <?php
                  $video_id = getYoutubeID($v->video_url);
                  ?>

                  <?php if ($video_id != ""): ?>
                    <iframe
                      style="width:100%; margin-bottom:20px;"
                      height="281"
                      src="https://www.youtube.com/embed/<?= $video_id ?>"
                      frameborder="0"
                      allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                      allowfullscreen>
                    </iframe>
                  <?php endif; ?>

                <?php endforeach; ?>

              </div>


              <!-- End Book Form -->
              <!-- Start Book Image -->
              <div class="book-image img-responsive">
                <img src="<?= base_url('uploads/' . $video_image->side_image); ?>" alt="" class="img-fluid">
              </div>
              <!-- End Book Image -->
            </div>
          </div>
        </div>
        <!-- End Booking Area -->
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