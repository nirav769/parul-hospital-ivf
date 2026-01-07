 <style>
   .book-form {
     padding: 50px;
   }

   .promo-video-wrapper {
     top: calc(100% - -70px);
     padding-left: 185px;
     padding-right: 185px;
   }

   a.close {

     float: right;
     font-size: 22px;
     font-weight: 700;
     padding: 8px;
     line-height: 1;
     color: #000;
     text-shadow: 0 1px 0 #fff;
     opacity: 1;
   }

   button.btn-close.close {
     float: right;
     /* background: white; */
     /* color: black; */
     margin: 10px;
     opacity: 1.0;
     padding: 12px 10px 10px 10px;
     font-size: 13px;
     border: 2px solid #f9f7f7;
     border-radius: 39px;
   }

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
 <!-- Modal -->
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

 <div class="modal fade" id="myModalload" role="dialog">
   <div class="modal-dialog">

     <!-- Modal content-->
     <div class="modal-content">
       <div class="modal-body frontmodel">
         <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
         <!--<button type="button" class="close" data-dismiss="modal"><img src="http://anniecabs.com/tea/assets/img/download.png"></button>-->
         <div class="book-form">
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
       </div>
     </div>

   </div>
 </div>
 <!-- ...::: Start Hero Section :::... -->
 <div class="hero-section hero-display hero-bg">
   <div class="box-wrapper">
     <div class="container">
       <div class="row align-items-center flex-column-reverse flex-md-row">
         <div class="col-12 col-md-6">
           <!-- Start Hero Content -->
           <div class="hero-content">
             <!--<h2 class="title highlight">Need right</h2>-->
             <h2 class="title"> <?= $banner->home_banner_title ?> </h2>
             <p><?= $banner->home_banner_description ?></p>
             <a href="<?php echo base_url('contact-us'); ?>" class="btn btn-lg btn-default btn-animate icon-space-left"><span>Contact Now <i
                   class="icofont-contact-add"></i></span></a>
           </div>
           <!-- End Hero Content -->
         </div>
         <div class="col-12 col-md-6">
           <!-- Start Hero Image -->
           <div class="hero-image-1">
             <?php if (!empty($banner->home_banner_image)) { ?>
               <img class="animate-top-bottom"
                 src="<?= base_url('uploads/' . $banner->home_banner_image); ?>"
                 alt="Home Banner">
             <?php } ?>

           </div>
           <div class="hero-image-2">
             <img class="animate-left-right" src="<?php echo base_url(); ?>assets/images/background/hero-bg-2.png" alt="">
           </div>
           <!-- End Hero Image -->
         </div>
       </div>
     </div>

     <!-- Start Social Link -->
     <div class="social-link">
       <a href="https://www.facebook.com/parulivfhospital" target="_blank"><i class="icofont-facebook"></i></a>
       <a href="https://www.instagram.com/parulhospital/" target="_blank"><i class="icofont-instagram"></i></a>
     </div>
     <!-- End Social Link -->

     <!-- Start Hero Background Shape -->
     <div class="hero-shape hero-shape-outline hero-shape-outline-1 animate-zoom-in-out"></div>
     <div class="hero-shape hero-shape-outline hero-shape-outline-2 animate-zoom-in-out"></div>
     <div class="hero-shape hero-shape-fill hero-shape-fill-1 animate-zoom-in-out"></div>
     <div class="hero-shape hero-shape-fill hero-shape-fill-2 animate-zoom-in-out"></div>
     <!-- End Hero Background Shape -->

   </div>
 </div>
 <!-- ...::: End Hero Section :::... -->

 <!-- ...::: Start About Display Section :::... -->
 <div class="about-display-section section-top-gap-50 section-fluid-185">
   <div class="box-wrapper">
     <div class="container-fluid">
       <div class="row">
         <div class="col-12 d-flex flex-column flex-md-row align-items-center">
           <div class="about-display-img">
             <img class="img-fluid animate-top-bottom" src="<?php echo base_url(); ?>assets/images/background/ferti2.jpg" alt="">
           </div>
           <!-- Start About Content -->
           <div class="about-content">
             <!-- Start Section Content -->
             <div class="secton-content">
               <span class="section-tag">About Us</span>
               <h2 class="section-title">
                 <span class="title-bold"><?= $about->home_about_title ?></span>
                 <span class="title-normal"></span>
               </h2>
             </div>
             <p><?= $about->home_about_description ?></p>
             <!-- <p>Parul Womens’ Hospital envisions an environment where all women have access to affordable, quality medical care.</p> -->
             <a href="<?php echo base_url('about-us'); ?>" class="btn btn-lg btn-default-outline btn-animate icon-space-left"><span> About Us <i class="icofont-double-right"></i></span></a>
             <!-- End Section Content -->
           </div>
           <!-- End About Content -->
         </div>
       </div>
     </div>
   </div>
 </div>
 </div>
 <!-- ...::: End About Display Section :::... -->

 <!-- ...::: Start About Display Section :::... -->
 <div class="about-display-section section-top-gap-50 section-fluid-185">
   <div class="box-wrapper">
     <div class="container-fluid">
       <div class="row">
         <div class="col-12 d-flex flex-column flex-md-row align-items-center">
           <!-- Start About Content -->
           <div class="about-content">
             <!-- Start Section Content -->
             <div class="secton-content">
               <span class="section-tag">Fertility Center</span>
               <h2 class="section-title">
                 <span class="title-bold"><?= $fertility->heading ?></span>
                 <span class="title-normal"></span>
               </h2>
             </div>
             <p><?= $fertility->description ?></p>


             <div class="accordion" id="accordionExample">

               <?php $i = 1;
                foreach ($services as $srv): ?>
                 <div class="accordion-item">

                   <h2 class="accordion-header" id="heading<?= $i; ?>">
                     <button class="accordion-button collapsed"
                       type="button"
                       data-bs-toggle="collapse"
                       data-bs-target="#collapse<?= $i; ?>"
                       aria-expanded="false"
                       aria-controls="collapse<?= $i; ?>">
                       <?= $srv->service_name; ?>
                     </button>
                   </h2>

                   <div id="collapse<?= $i; ?>"
                     class="accordion-collapse collapse"
                     aria-labelledby="heading<?= $i; ?>"
                     data-bs-parent="#accordionExample">

                     <div class="accordion-body">
                       <?= $srv->service_information; ?>
                     </div>

                   </div>

                 </div>
               <?php $i++;
                endforeach; ?>

             </div>



           </div>
           <!-- End About Content -->
           <div class="about-display-img" style="margin-right: 0px;">
             <img class="img-fluid animate-top-bottom" src="<?php echo base_url('uploads/' . $fertility->image); ?>" alt="">
           </div>
         </div>
       </div>
     </div>
   </div>
 </div>
 </div>
 <!-- ...::: End About Display Section :::... -->

 <!-- Services section start here -->
 <section class="service-section style-1 section-top-gap-50 section-inner-bg">
   <div class="pattan-shape"></div>
   <div class="container">
     <div class="row">
       <div class="col-12">
         <div class="secton-content">
           <span class="section-tag">Our Services </span>
           <h2 class="section-title">
             <span class="title-bold"><?= $service_title->title ?></span>
           </h2>
         </div>
       </div>
     </div>
   </div>
   <div class="service-area section-inner-bg">
     <div class="container">
       <div class="row justify-content-center">
         <div class="col-12">
           <div class="section-wrapper">
             <div class="row align-items-center">

               <!-- LEFT SIDE TABS -->
               <div class="col-xl-3 col-12">
                 <div class="service-tab-top">
                   <ul class="nav nav-tabs lab-ul" id="myTab" role="tablist">

                     <?php $i = 1;
                      foreach ($our_services as $srv): ?>
                       <li class="nav-item" role="presentation">
                         <a class="nav-link d-flex align-items-center <?= ($i == 1 ? 'active' : '') ?>"
                           id="tab-<?= $srv->id; ?>"
                           data-bs-toggle="tab"
                           href="#service-<?= $srv->id; ?>"
                           role="tab">

                           <!-- ICON -->
                           <img src="<?= base_url('uploads/' . $srv->service_icon); ?>"
                             alt="icon">
                           <p><?= $srv->service_name; ?></p>

                         </a>
                       </li>
                     <?php $i++;
                      endforeach; ?>

                   </ul>
                 </div>
               </div>

               <!-- RIGHT SIDE CONTENT -->
               <div class="col-xl-9 col-12">
                 <div class="tab-content" id="myTabContent">

                   <?php $i = 1;
                    foreach ($our_services as $srv): ?>

                     <div class="tab-pane fade <?= ($i == 1 ? 'show active' : '') ?>"
                       id="service-<?= $srv->id; ?>" role="tabpanel">

                       <div class="card">
                         <div class="row no-gutters align-items-center flex-row-reverse">

                           <!-- SERVICE IMAGE -->
                           <div class="col-lg-5">
                             <div class="service-thumb">
                               <img src="<?= base_url('uploads/' . $srv->service_image); ?>"
                                 class="card-img" alt="service-img">

                               <div class="st-icon">
                                 <img src="<?= base_url('uploads/' . $srv->service_icon); ?>"
                                   alt="icon">
                               </div>
                             </div>
                           </div>

                           <!-- TEXT CONTENT -->
                           <div class="col-lg-7">
                             <div class="card-body">

                               <!-- HEADING -->
                               <h4><?= $srv->service_heading; ?></h4>

                               <!-- DESCRIPTION -->
                               <p><?= $srv->service_information; ?></p>

                               <!-- POINTS LIST -->
                               <ul class="lab-ul">
                                 <?php
                                  $points = explode(',', $srv->service_points);
                                  foreach ($points as $p):
                                  ?>
                                   <li>
                                     <a href="javascript:void(0)">
                                       <i class="icofont-rounded-double-right"></i>
                                       <?= trim($p); ?>
                                     </a>
                                   </li>
                                 <?php endforeach; ?>
                               </ul>

                             </div>
                           </div>

                         </div>
                       </div>

                     </div>

                   <?php $i++;
                    endforeach; ?>

                 </div>
               </div>

             </div>
           </div>
         </div>
       </div>
     </div>
   </div>

 </section>
 <!-- Services section ending here -->

 <!-- ...::: Start About Display Section :::... -->
 <div class="about-display-section section-top-gap-50 section-fluid-185">
   <div class="box-wrapper">
     <div class="container">
       <div class="row">
         <div class="col-12 d-flex flex-column flex-md-row align-items-center">
           <!-- Start About Content -->
           <div class="about-content">
             <!-- Start Section Content -->
             <div class="secton-content">
               <span class="section-tag">Patient Guide</span>
               <h2 class="section-title">
                 <span class="title-bold">Understanding IVF </span><br>
                 <span class="title-normal"></span>
               </h2><br>
             </div>


             <?php
              foreach ($guides as $guide) { ?>
               <div class="column_attr clearfix">
                 <h4 style="text-align:left;margin-top: 20px;"><strong><?= $guide->home_patient_guide_title ?> </strong></h4>
                 <p style="text-align: justify;margin: 0;" style="text-align:left;"> <?= $guide->home_patient_guide_description ?></p> <br>
               </div>
             <?php  } ?>





           </div>
           <!-- End About Content -->
           <div class="about-display-img" style="margin-right: 0px;">
             <img class="img-fluid animate-top-bottom"
               src="<?= base_url('uploads/' . $guide_img->home_patient_guide_image); ?>"
               alt="">
           </div>
         </div>
       </div>
     </div>
   </div>
 </div>
 </div>
 <!-- ...::: End About Display Section :::... -->

 <!-- ...::: Start Doctors Team Display Section :::... -->
 <div id="doctors-team" class="doctors-team-display padding-tb pos-relative overflow-hidden" style="background: #f6faff; padding-top:40px;">
   <div class="box-wrapper">
     <div class="container">
       <div class="row">
         <div class="col-12">
           <!-- Start Section Content -->
           <div class="secton-content section-shape text-center">
             <span class="section-tag">Parul Womens’ Hospital & IVF Center Doctor’s</span>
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
 <div class="essential-section section-inner-padding-50 section-fluid-185 section-inner-bg">
   <div class="box-wrapper">
     <div class="container-fluid">
       <div class="row">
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

 <!-- ...::: Start Cases Display Section :::... --
    <div class="cases-display-section section-fluid-185 section-top-gap-200">
      <div class="box-wrapper">
        <div class="container-fluid">
          <div class="row ">
            <div class="col-12 d-flex flex-md-row flex-column align-items-center justify-content-between">
              <!-- Start Section Content --
              <div class="secton-content">
                <span class="section-tag">Pregnancy Cases</span>
                <h2 class="section-title">
                  <span class="title-bold">Successful cases of</span>
                  <br>
                  <span class="title-normal">Parul Womens’ Hospital & IVF Center.</span>
                </h2>
              </div>
              <!-- End Section Content --

              <!-- Start Emergency Call Box --
              <div class="emergency-call-box">
                <div class="content text-center">
                  <h4 class="title">Are you looking for fertility & IVF center? <a href="tel:07927470001">079-27470001</a> </h4>
                  <a href="<?php base_url('appointment'); ?>" class="icon-space-left">Doctors schedule <i class="icofont-double-right"></i></a>
                </div>
              </div>
              <!-- Eed Emergency Call Box --
            </div>
          </div>
          <!-- Start Cases Area --
          <div class="cases-area">
            <div class="row">
              <div class="col-12">
                <!-- Start Cases Slider --
                <div class="cases-slider default-slider-nav pos-relative">
                  <!-- Slider main container --
                  <div class="swiper-container">
                    <!-- Additional required wrapper --
                    <div class="swiper-wrapper">
                      <!-- Start Cases Single Item --
                      <div class="cases-slider-single-item swiper-slide">
                        <a href="javascript:void(0)" class="image img-responsive text-center">
                          <img src="<?php echo base_url(); ?>assets/images/slider/cases/cases-slider-img-1.png" alt="">
                        </a>
                        <div class="content text-center">
                          <h4 class="title">Fertility Medication</h4>
                          <!--<a href="cases-details.html" class="btn btn-sm btn-light-pink">Case Details</a>-->
 </div>
 </div>
 <!-- End Cases Single Item --
                      <!-- Start Cases Single Item --
                      <div class="cases-slider-single-item swiper-slide">
                        <a href="javascript:void(0)" class="image img-responsive  text-center">
                          <img src="<?php echo base_url(); ?>assets/images/slider/cases/cases-slider-img-2.png" alt="">
                        </a>
                        <div class="content text-center">
                          <h4 class="title">Guided Ultrasound</h4>
                          <!--<a href="cases-details.html" class="btn btn-sm btn-light-yellow">Case Details</a>-->
 </div>
 </div>
 <!-- End Cases Single Item --
                      <!-- Start Cases Single Item --
                      <div class="cases-slider-single-item swiper-slide">
                        <a href="javascript:void(0)" class="image img-responsive text-center">
                          <img src="<?php echo base_url(); ?>assets/images/slider/cases/cases-slider-img-3.png" alt="">
                        </a>
                        <div class="content text-center">
                          <h4 class="title">Infant Activities</h4>
                          <!--<a href="cases-details.html" class="btn btn-sm btn-light-cyan">Case Details</a>-->
 </div>
 </div>
 <!-- End Cases Single Item --
                      
                      <!-- Start Cases Single Item --
                      <div class="cases-slider-single-item swiper-slide">
                        <a href="javascript:void(0)" class="image img-responsive text-center">
                          <img src="<?php echo base_url(); ?>assets/images/slider/cases/cases-slider-img-4.png" alt="">
                        </a>
                        <div class="content text-center">
                          <h4 class="title">Proper Treatment</h4>
                          <!--<a href="cases-details.html" class="btn btn-sm btn-light-cyan">Case Details</a>-->
 </div>
 </div>
 <!-- End Cases Single Item --
                      
                      <!-- Start Cases Single Item --
                      <div class="cases-slider-single-item swiper-slide">
                        <a href="javascript:void(0)" class="image img-responsive text-center">
                          <img src="<?php echo base_url(); ?>assets/images/slider/cases/cases-slider-img-5.png" alt="">
                        </a>
                        <div class="content text-center">
                          <h4 class="title">Health Checkup</h4>
                          <!--<a href="cases-details.html" class="btn btn-sm btn-light-cyan">Case Details</a>-->
 </div>
 </div>
 <!-- End Cases Single Item --
                    </div>
                  </div>

                  <!-- If we need navigation buttons --
                  <div class="swiper-button-prev"></div>
                  <div class="swiper-button-next"></div>
                </div>
                <!-- End Cases Slider --
              </div>
            </div>
          </div>
          <!-- End Cases Area --
        </div>
      </div>
    </div>
    <!-- ...::: End Cases Display Section :::... -->



 <!-- ...::: Start Support Display Section :::... -->
 <div class="support-display-section">
   <div class="box-wrapper">
     <div class="d-flex flex-xl-row flex-column justify-content-between" style="display:none !important;">
       <!-- Start Section Content -->
       <div class="section-box">
         <div class="secton-content section-fluid-185">
           <span class="section-tag">Our Activities </span>
           <h2 class="section-title">
             <span class="title-bold">Best Activities of</span>
             <br>
             <span class="title-normal">Parul Womens’ Hospital & IVF Center</span>
           </h2>
         </div>
       </div>
       <!-- End Section Content -->
       <!-- Start Company Logo Slider-->
       <div class="company-logo-slider">
         <img src="<?php echo base_url(); ?>assets/images/vitro-fertilization.png" class="activityfm">
         <img src="<?php echo base_url(); ?>assets/images/baby-stape.png" class="activityfeet">
       </div>
       <!-- End Company Logo Slider-->
     </div>
     <!-- Start Promo Video -->
     <div class="promo-video-wrapper">
       <div class="promo-video">
         <div class="image-1">
           <img class="img-fluid animate-top-bottom" src="<?php echo base_url('uploads/' . $home_info_section_two->image_left); ?>" alt="">
         </div>
         <div class="d-flex flex-column flex-sm-row d-lg-block justify-content-between align-items-center">
           <div class="promo-content">
             <h3> </h3>
             <?php
              $info = explode('.', $home_info_section_two->content)
              ?>

             <p style="line-height: 35px;">
               <?php foreach ($info as $content): ?>
                 <?php if (trim($content) != ""): ?>
                   <?= trim($content) ?>.<br>
                 <?php endif; ?>
               <?php endforeach; ?>
             </p>
           </div>
           <div class="image-2 d-none d-lg-block">
             <img class="img-fluid animate-left-right" src="<?php echo base_url('uploads/' . $home_info_section_two->image_right); ?>" alt="">
           </div>
         </div>
       </div>
     </div>
     <!-- End Promo Video -->
   </div>
 </div>
 <!-- ...::: End Support Display Section :::... -->

 <!-- ...::: Start Testimonial Display Section :::... -->
 <div class="testimonial-display-section testimonial-display-section-custome-margin-top section-fluid-185">
   <div class="box-wrapper">
     <div class="container-fluid">
       <div class="row">
         <div class="col-12">
           <!-- Start Section Content -->
           <div class="secton-content text-center">
             <span class="section-tag">Instagram Feed</span>
             <h2 class="section-title">
               <span class="title-bold">Got awesome feed</span>
               <br>
               <span class="title-normal">from Parul Womens’ hospital instagram feed</span>
             </h2>
           </div>
           <!-- End Section Content -->
         </div>

         <!-- Start Testimonial Area -->
         <div class="testimonial-area section-top-gap-150">
           <div class="row">
             <div class="col-12">
               <!-- Start Testimonial Slider -->
               <div class="testimonial-slider-style-1">
                 <!-- Slider main container -->
                 <div class="swiper-container">
                   <!-- Additional required wrapper -->
                   <div class="swiper-wrapper">
                     <?php
                      // query the user media
                      $fields = "id,caption,media_type,media_url,permalink,thumbnail_url,timestamp,username";
                      $token = "IGQVJWVjAxcklpMTM1dnVTZAnVVdEZAsZAzBQZAmpUQnZAiN1dvY1FZAeDRpLTVQdnJXWGZAoblRjeWdmTHQ2OHN1WFpnZAWpHMVRWWXQwbmVGZAU1rTVhhdUczZAlVpS0FFbDhDWEtwTVh6TWVzRzNpaDk4ZAHFRRQZDZD";
                      $limit = 20;

                      $json_feed_url = "https://graph.instagram.com/me/media?fields={$fields}&access_token={$token}&limit={$limit}";
                      $json_feed = @file_get_contents($json_feed_url);
                      $contents = json_decode($json_feed, true, 512, JSON_BIGINT_AS_STRING);


                      foreach ($contents["data"] as $post) {

                        $username = isset($post["username"]) ? $post["username"] : "";
                        $caption = isset($post["caption"]) ? $post["caption"] : "";
                        $media_url = isset($post["media_url"]) ? $post["media_url"] : "";
                        $permalink = isset($post["permalink"]) ? $post["permalink"] : "";
                        $media_type = isset($post["media_type"]) ? $post["media_type"] : "";
                      ?>
                       <!-- Start Tesimonial Slider Single Item -->
                       <div class="tesimonial-slider-single-item-style-1 swiper-slide">
                         <div class="testimonial-box">
                           <?php
                            if ($media_type == "VIDEO") {
                              echo "<video controls style='width:100%; display: block !important;'>
                                        <source src='{$media_url}' type='video/mp4'>
                                        Your browser does not support the video tag.
                                    </video>";
                            } else {
                              echo "<a href='{$permalink}' target='_blank'><img src='{$media_url}'/></a>";
                            }
                            ?>
                         </div>
                       </div>
                       <!-- End Tesimonial Slider Single Item -->
                     <?php } ?>
                   </div>
                 </div>
                 <!-- End Testimonial Slider -->
               </div>
               <!-- End Testimonial Slider -->
             </div>
           </div>
           <!-- End Testimonial Area -->
         </div>
         <!-- End Testimonial Area -->
       </div>
     </div>
   </div>
 </div>
 <!-- ...::: End Testimonial Display Section :::... -->

 <?php /*
    <!-- ...::: Start Blog Feed Display Section :::... -->
    <div class="blog-feed-display-section  section-inner-padding-200 section-top-gap-200 section-inner-bg pos-relative overflow-hidden">
      <div class="box-wrapper">
        <div class="container">
          <div class="row align-items-center flex-column-reverse flex-lg-row">
            <div class="col-lg-6 ">
              <!-- Start Blog Feed Slider -->
              <div class="blog-feed-slider pos-relative">
                <!-- Slider main container -->
                <div class="swiper-container">
                  <!-- Additional required wrapper -->
                  <div class="swiper-wrapper">
                    <!-- Start Blog Feed Single Item -->
                    <div class="blog-feed-single-item swiper-slide">
                      <div class="image">
                        <img src="<?php echo base_url(); ?>assets/images/blog/blog-feed-img-1.jpg" alt="">
                      </div>
                      <div class="content">
                        <div class="info">
                          <a href="" class="catagory">Pregnancy</a>
                          <div class="meta-data">
                            <a href="#" class="author">Ricardo Black</a>
                            <a href="#" class="date">24 Feb, 2021</a>
                          </div>
                        </div>
                        <h5 class="title"> <a href="javascript:void(0)">Cover anything and everything from weekly
                            development guides to personal birth stories</a></h5>
                        <a href="javascript:void(0)" class="btn btn-sm btn-light-blue">Details <i
                            class="icofont-double-right"></i></a>
                      </div>
                    </div>
                    <!-- End Blog Feed Single Item -->
                    <!-- Start Blog Feed Single Item -->
                    <div class="blog-feed-single-item swiper-slide">
                      <div class="image">
                        <img src="<?php echo base_url(); ?>assets/images/blog/blog-feed-img-2.jpg" alt="">
                      </div>
                      <div class="content">
                        <div class="info">
                          <a href="" class="catagory">Medical</a>
                          <div class="meta-data">
                            <a href="#" class="author">Warm Hilton</a>
                            <a href="#" class="date">20 Feb, 2021</a>
                          </div>
                        </div>
                        <h5 class="title"> <a href="javascript:void(0)">This is what you'll want to know about every
                            symptom</a></h5>
                        <a href="javascript:void(0)" class="btn btn-sm btn-light-blue">Details <i
                            class="icofont-double-right"></i></a>
                      </div>
                    </div>
                    <!-- End Blog Feed Single Item -->
                    <!-- Start Blog Feed Single Item -->
                    <div class="blog-feed-single-item swiper-slide">
                      <div class="image">
                        <img src="<?php echo base_url(); ?>assets/images/blog/blog-feed-img-3.jpg" alt="">
                      </div>
                      <div class="content">
                        <div class="info">
                          <a href="" class="catagory">Dental</a>
                          <div class="meta-data">
                            <a href="#" class="author">Plain Merrill</a>
                            <a href="#" class="date">15 Feb, 2021</a>
                          </div>
                        </div>
                        <h5 class="title"> <a href="javascript:void(0)">All you need to know about staying healthy and
                            safe while you're pregnant.</a></h5>
                        <a href="javascript:void(0)" class="btn btn-sm btn-light-blue">Details <i
                            class="icofont-double-right"></i></a>
                      </div>
                    </div>
                    <!-- End Blog Feed Single Item -->
                  </div>
                </div>
                <!-- If we need pagination -->
                <div class="swiper-pagination"></div>
              </div>
              <!-- End Blog Feed Slider -->
            </div>

            <div class="col-lg-5 offset-lg-1 ">
              <!-- Start Section Content -->
              <div class="secton-content text-center text-lg-start">
                <span class="section-tag">Latest News</span>
                <h2 class="section-title">
                  <span class="title-bold">We give some tips for baby and mom</span>
                  <br>
                  <span class="title-normal">you can check our recent blog post.</span>
                </h2>
                <p>Lorem Ipsum simply dummy printing and tyesetting industry has been
                  standard dummy text ever since the when known pnter took galley type
                  to make specimen book.</p>
              </div>
              <!-- End Section Content -->
            </div>
          </div>
        </div>
        <!-- Start Doctor Shape -->
        <div class="blog-feed-shape blog-feed-shape-1"></div>
        <div class="blog-feed-shape blog-feed-shape-2"></div>
        <!-- End Doctor Shape -->
      </div>
    </div>
    <!-- ...::: End Blog Feed Display Section :::... -->
    
    */ ?>

 <!-- ...::: Start Contat Banner Display Section :::... -->
 <div class="contact-banner-display-section ">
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