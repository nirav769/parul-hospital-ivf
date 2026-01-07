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

 <!-- ...::: Start Breadcrumb Section :::... -->
 <div class="breadcrumb-section breadcrumb-bg">
   <div class="box-wrapper">
     <div class="container">
       <div class="row">
         <div class="col-12">
           <div class="container text-center">
             <h2 class="title">Contact Us</h2>
             <nav aria-label="breadcrumb">
               <ol class="breadcrumb justify-content-center">
                 <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                 <li class="breadcrumb-item active" aria-current="page">Contact</li>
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

 <!-- ...::: Start Contact Section :::... -->
 <div class="contact-section">
   <div class="box-wrapper contact-box-wrapper">

     <!-- Start Contact Info -->
     <div class="contact-info">
       <div class="contact-info-single-item">
         <h4 class="title">Contact</h4>
         <div class="contact-address">
           <address class="contact-address-single-item">
             <span class="icon"><i class="icofont-google-map"></i></span>
             <span class="text"><?= $contact_info->address ?></span>
           </address>

           <a href="tel:+917490051234" class="contact-address-single-item">
             <span class="icon"><i class="icofont-phone"></i></span>
             <span class="text"><?= $contact_info->phone1 . ' / ' . $contact_info->phone2 . ' / ' . $contact_info->phone3 ?></span>
           </a>

           <a href="mailto:parulhospital@yahoo.in" class="contact-address-single-item">
             <span class="icon"><i class="icofont-envelope"></i></span>
             <span class="text"><?= $contact_info->email ?></span>
           </a>
         </div>
       </div>
       <div class="contact-info-single-item single-sidebar">
         <h4 class="title">Our Opening Hours</h4>
         <div class="timetable-widget">
           <div class="widget-wrapper bg-white padding-30 mb-2">
             <ul class="lab-ul">
               <li>
                 <p class="day-name"></p>
                 <p class="day-name"><strong>Morning</strong></p>
                 <p class="day-name"><strong>Evening</strong></p>
               </li>
               <li>
                 <p class="day-name">Monday &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                 <p class="day-time"><?= $opening_hours->mon_morning ?></p>
                 <p class="day-time"><?= $opening_hours->mon_evening ?></p>
               </li>
               <li>
                 <p class="day-name">Tuesday &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                 <p class="day-time"><?= $opening_hours->tue_morning ?></p>
                 <p class="day-time"><?= $opening_hours->tue_evening ?></p>
               </li>
               <li>
                 <p class="day-name">Wednesday</p>
                 <p class="day-time"><?= $opening_hours->wed_morning ?></p>
                 <p class="day-time"><?= $opening_hours->wed_evening ?></p>
               </li>
               <li>
                 <p class="day-name">Thursday &nbsp;&nbsp;&nbsp;</p>
                 <p class="day-time"><?= $opening_hours->thu_morning ?></p>
                 <p class="day-time"><?= $opening_hours->thu_evening ?></p>
               </li>

               <li>
                 <p class="day-name">Friday &nbsp;</p>
                 <p class="day-time"><?= $opening_hours->fri_morning ?></p>
                 <p><?= !empty($opening_hours->fri_evening) ? $opening_hours->fri_evening : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' ?></p>
                 <!-- <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p> -->
               </li>
               <li>
                 <p class="day-name">Saturday &nbsp;</p>
                 <p class="day-time"><?= $opening_hours->sat_morning ?></p>
                 <p><?= !empty($opening_hours->sat_evening) ? $opening_hours->sat_evening : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' ?></p>
                 <!-- <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p> -->
               </li>
               <li>
                 <p class="day-name">Sunday &nbsp;</p>
                 <p class="day-time"><?= $opening_hours->sun_morning ?></p>
                 <p><?= !empty($opening_hours->sun_evening) ? $opening_hours->sun_evening : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' ?></p>
                 <!-- <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p> -->
               </li>

             </ul>
           </div>
         </div>
       </div>
     </div>
     <!-- End Contact Info -->

     <!-- Start Book Form -->
     <div class="book-form book-form-3">
       <h3 class="title">Need your help?<span>You can contact us today</span></h3>
       <form id="contact-form" class="default-form-group" action="<?= base_url('admin/submit_contact_form'); ?>" method="post">
         <div class="row mb-n20">
           <div class="col-12 mb-20">
             <!-- Start From Group SingleI tem  -->
             <div class="default-form-group-single-item border-dark-gray">
               <input name="name" type="text" placeholder="Your name" required>
             </div>
             <!-- End From Group SingleItem  -->
           </div>
           <div class="col-12 mb-20">
             <!-- Start From Group SingleI tem  -->
             <div class="default-form-group-single-item border-dark-gray">
               <input name="email" type="email" placeholder="Your email" required>
             </div>
             <!-- End From Group SingleItem  -->
           </div>
           <div class="col-12 col-sm-6 mb-20">
             <!-- Start From Group SingleI tem  -->
             <div class="default-form-group-single-item border-dark-gray">
               <input name="subject" type="text" placeholder="Subject" required>
             </div>
             <!-- End From Group SingleItem  -->
           </div>
           <div class="col-12 col-sm-6 mb-20">
             <!-- Start From Group SingleI tem  -->
             <div class="default-form-group-single-item border-dark-gray">
               <input type="text" id="datepicker" name="date" placeholder="Date" required>
             </div>
             <!-- End From Group SingleItem  -->
           </div>
           <div class="col-12 mb-20">
             <div class="default-form-group-single-item border-dark-gray">
               <textarea name="message" rows="4" placeholder="Write you present condition..." required></textarea>
             </div>
           </div>
         </div>
         <div class="submit-btn text-center">
           <button type="submit" class="btn btn-lg btn-default-alt btn-animate icon-space-left"><span> Send Now <i class="icofont-double-right"></i></span></button>
         </div>
         <p class="form-messege"></p>
       </form>
     </div>
     <!-- End Book Form -->

   </div>
 </div>
 <!-- ...::: End Contact Section :::... -->

 <!-- Start Map -->
 <div class="map-box">
   <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1570.3670938967532!2d72.533816!3d23.047241!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x5c8c35b5892d2e88!2sParul%20Women&#39;s%20Hospital%20%26%20IVF%20Center!5e1!3m2!1sen!2sin!4v1637658249610!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
 </div>
 <!-- End Map -->