<a rel="noreferrer" href="https://api.whatsapp.com/send?phone=7490051234&amp;text=hello" class="float" target="_blank">
  <i class="icofont-whatsapp my-float"></i>
</a>
<style>
  .float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 101px;
    right: 20px;
    background-color: #25d366;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 100;
  }

  a.float:hover {
    color: #fff;
  }

  i.icofont-whatsapp.my-float {
    margin-top: 15px;
    display: block;
  }
</style>
<?php
$contact = $this->db->get('contact_info')->row();
?>
<!-- ...::: Start Footer Section :::... -->
<footer class="footer-section section-top-gap-50">
  <!-- Start Footer Top Area -->
  <div class="footer-top-area section-inner-padding-200">
    <div class="footer-top-shape">
      <img class="img-width" src="<?php echo base_url(); ?>assets/images/background/footer-shape-bg.png" alt="">
    </div>
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="footer-top-box-wrapper">
            <!-- Start Footer About -->
            <div class="footer-top-single-item footer-about">
              <a href="<?php echo base_url(); ?>" class="logo">
                <img class="img-fluid" src="<?php echo base_url(); ?>assets/images/logo/logowhite.png" alt="">
              </a>
              <p>Parul Women’s Hospital & IVF Center Provides Urogynec Services, Gynec Services, Embroyology Procedure, Male Infertility Solution, Infertility Services etc.</p>
            </div>
            <!-- End Footer About -->
            <!-- Start Footer Widget -->
            <div class="footer-top-single-item footer-menu footer-widget">
              <h4 class="title">Links</h4>

              <ul class="footer-nav">
                <li><a href="<?php echo base_url(); ?>about-us">About Us</a></li>
                <li><a href="<?php echo base_url(); ?>infrastructure">Infrastructure</a></li>
                <li><a href="<?php echo base_url(); ?>ivf-treatment">Service</a></li>
                <li><a href="<?php echo base_url(); ?>patient">For Patient</a></li>
                <li><a href="<?php echo base_url(); ?>contact-us">Contact</a></li>
              </ul>
            </div>
            <!-- End Footer Widget -->
            <!-- Start Footer Widget -->
            <div class="footer-top-single-item footer-social footer-widget">
              <h4 class="title">Follow Us</h4>

              <ul class="social-link-2">
                <li>
                  <a href="https://www.facebook.com/parulivfhospital" target="_blank">
                    <span class="icon"><i class="icofont-facebook"></i></span>
                    <span class="text">Facebook</span>
                  </a>
                </li>
                <li>
                  <a href="https://www.instagram.com/parulhospital/" target="_blank">
                    <span class="icon"><i class="icofont-instagram"></i></span>
                    <span class="text">Instagram</span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- End Footer Widget -->
            <!-- Start Footer Widget -->
            <div class="footer-top-single-item footer-contact footer-widget">
              <h4 class="title">Contact</h4>

              <div class="footer-info">
                <address class="footer-single-info">
                  <span class="icon"><i class="icofont-google-map"></i></span>
                  <span class="text">Address: <?= $contact->address ?></span>
                </address>
                <a href="tel:+917490051234" class="footer-single-info">
                  <span class="icon"><i class="icofont-phone"></i></span>
                  <span class="text"><?= $contact->phone1 ?> </br> <?= $contact->phone2 ?> </br> <?= $contact->phone3 ?> </span>
                </a>
                <a href="mailto:parulhospital@yahoo.in" class="footer-single-info">
                  <span class="icon"><i class="icofont-envelope"></i></span>
                  <span class="text"><?= $contact->email ?></span>
                </a>
              </div>
            </div>
            <!-- End Footer Widget -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- End Footer Top Area -->

  <!-- Start Footer BottomArea -->
  <div class="footer-bottom-area">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <p class="copyright-text text-center">
            &copy; 2021 <a class="mark-color" href="<?php echo base_url(); ?>">Parul Women’s Hospital & IVF Center</a>. Made with <i
              class="icofont-heart mark-color"></i> by <a target="_blank" rel="noopener"
              href="https://www.sparkstoideas.com/" class="company-site mark-color"> Sparkstoideas </a>
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- End Footer Bottom Area-->
</footer>
<!-- ...::: End Footer Section :::... -->

<!-- material-scrolltop button -->
<button class="material-scrolltop" type="button"></button>
</main>

<!-- ::::::::::::::All JS Files here :::::::::::::: -->
<!-- Global Vendor, plugins JS -->
<script src="<?php echo base_url(); ?>assets/js/vendor/modernizr-3.11.2.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/jquery-3.6.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/jquery-migrate-3.3.3.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/popper.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/vendor/jquery-ui.min.js"></script>

<!--Plugins JS-->
<script src="<?php echo base_url(); ?>assets/js/plugins/swiper-bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/plugins/circle-progress.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/plugins/ajax-mail.js"></script>
<script src="<?php echo base_url(); ?>assets/js/plugins/venobox.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/plugins/material-scrolltop.js"></script>


<!-- Use the minified version files listed below for better performance and remove the files listed above -->
<!-- <script src="<?php echo base_url(); ?>assets/js/vendor/vendor.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/plugins/plugins.min.js"></script> -->

<!-- Main JS -->
<script src="<?php echo base_url(); ?>assets/js/main.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script>
  // Fancybox Configuration
  $('[data-fancybox="gallery"]').fancybox({
    buttons: ["slideShow", "thumbs", "zoom", "fullScreen", "share", "close"],
    loop: false,
    protect: true
  });
</script> <!-- ...::: End Contat Banner Display Section :::... -->
<script>
  $(document).ready(function() {
    $("#myModalload").modal('show');
  });
</script>
</body>

</html>