<!-- ...::: Start Breadcrumb Section :::... -->
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<?php if ($this->session->flashdata('success')):
  $msg = $this->session->flashdata('success');
  $this->session->unset_userdata('success'); // VERY IMPORTANT
?>
  <script>
    swal({
      title: "Success!",
      text: "<?= $msg ?>",
      icon: "success",
      button: "OK",
    });
  </script>
<?php endif; ?>


<div class="breadcrumb-section breadcrumb-bg">
  <div class="box-wrapper">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="container text-center">
            <h2 class="title">Appoinment</h2>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Appoinment</li>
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
      <div class="row" style="margin-top:-100px;">
        <!-- Start Booking Area -->
        <div class="booking-display-section section-fluid-100">
          <div class="row">
            <div class="col-12 d-flex flex-md-row flex-column-reverse justify-content-between align-items-center">
              <!-- Start Book Form -->
              <div class="book-form book-form-1 mr-135">
                <h3 class="title">Need our help?<span>Make an appoinment</span></h3>
                <form class="default-form-group" action="<?= base_url('admin/submit_appointment_form'); ?>"
                  method="post">
                  <div class="row mb-n20">
                    <div class="col-12 mb-20">
                      <!-- Start From Group SingleI tem  -->
                      <div class="default-form-group-single-item border-white">
                        <input name="name" type="text" placeholder="Your name" required>
                      </div>
                      <!-- End From Group SingleItem  -->
                    </div>
                    <div class="col-12 mb-20">
                      <!-- Start From Group SingleI tem  -->
                      <div class="default-form-group-single-item border-white">
                        <input name="email" type="email" placeholder="Your email" required>
                      </div>
                      <!-- End From Group SingleItem  -->
                    </div>
                    <div class="col-12 col-sm-6 mb-20">
                      <!-- Start From Group SingleI tem  -->
                      <div class="default-form-group-single-item border-white">
                        <input name="mobile" type="text" placeholder="Mobile Number" required>
                      </div>
                      <!-- End From Group SingleItem  -->
                    </div>
                    <div class="col-12 col-sm-6 mb-20">
                      <!-- Start From Group SingleI tem  -->
                      <div class="default-form-group-single-item border-white">
                        <input name="date" type="text" id="datepicker" placeholder="Date" required>
                      </div>
                      <!-- End From Group SingleItem  -->
                    </div>
                    <div class="col-12 mb-20">
                      <div class="default-form-group-single-item border-white">
                        <textarea name="message" rows="4" placeholder="Write you present condition..." required></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="submit-btn text-center">
                    <button type="submit" class="btn btn-lg btn-default btn-animate icon-space-left"><span> Book Now
                        <i class="icofont-double-right"></i></span></button>
                  </div>
                </form>
              </div>
              <!-- End Book Form -->
              <!-- Start Book Image -->
              <div class="book-image img-responsive">
                <img class="animate-top-bottom" src="<?php echo base_url('uploads/' . $home_info_section_one->image); ?>" alt="">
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
 