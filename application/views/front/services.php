<!-- ...::: Start Breadcrumb Section :::... -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="box-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="container text-center">
                        <h2 class="title">Services</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Services</li>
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

<!-- Services section start here -->
<section id="services-section" class="service-section style-1 section-top-gap-50 section-inner-bg">
    <div class="pattan-shape"></div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="secton-content">
                    <span class="section-tag">Our Services</span>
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

                                        <?php foreach ($our_services as $srv): ?>
                                            <li class="nav-item" role="presentation">

                                                <!-- ACTIVE TAB SET BY $active_id -->
                                                <a class="nav-link d-flex align-items-center 
                                                    <?= ($srv->id == $active_id ? 'active' : '') ?>"
                                                    id="tab-<?= $srv->id; ?>"
                                                    data-bs-toggle="tab"
                                                    href="#service-<?= $srv->id; ?>"
                                                    role="tab">

                                                    <img src="<?= base_url('uploads/' . $srv->service_icon); ?>" alt="icon">
                                                    <p><?= $srv->service_name; ?></p>

                                                </a>
                                            </li>
                                        <?php endforeach; ?>

                                    </ul>
                                </div>
                            </div>

                            <!-- RIGHT SIDE CONTENT -->
                            <div class="col-xl-9 col-12">
                                <div class="tab-content" id="myTabContent">

                                    <?php foreach ($our_services as $srv): ?>

                                        <div class="tab-pane fade 
                                            <?= ($srv->id == $active_id ? 'show active' : '') ?>"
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

                                                            <h4><?= $srv->service_heading; ?></h4>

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

                                    <?php endforeach; ?>

                                </div>
                            </div>

                        </div><!-- row -->
                    </div><!-- wrapper -->
                </div>
            </div>
        </div>
    </div>

</section>

<!-- Services section ending here -->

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