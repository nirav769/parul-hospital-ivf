<style>
    .ccth-content {
        display: none;
    }

    .lab-ul {
        padding-inline-start: 40px;
    }

    @media only screen and (max-width: 600px) {
        .lab-ul {
            padding-inline-start: 0px;
        }
    }
</style>
<!-- ...::: Start Breadcrumb Section :::... -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="box-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="container text-center">
                        <h2 class="title">For Patient</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">For Patient</li>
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
<section class="service-section style-1 padding-tb section-inner-bg">
    <div class="pattan-shape"></div>
    <div class="container" style="margin-top:-40px;">
        <div class="row">
            <div class="col-12">
                <div class="secton-content">
                    <span class="section-tag"><?= $for_patient_1st_section->subtitle ?></span>
                    <h2 class="section-title">
                        <span class="title-bold"><?= $for_patient_1st_section->title ?></span>
                    </h2>
                    <p><?= $for_patient_1st_section->content ?></p>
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
                            <div class="col-xl-3 col-12">
                                <div class="service-tab-top">
                                    <ul class="nav nav-tabs lab-ul" id="myTab" role="tablist">

                                        <?php $i = 1;
                                        foreach ($stages as $stage): ?>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link d-flex align-items-center <?= ($i == 1 ? 'active' : '') ?>"
                                                    data-bs-toggle="tab"
                                                    href="#stage<?= $stage->id ?>"
                                                    role="tab">
                                                    <p><?= $stage->stage_title ?></p>
                                                </a>
                                            </li>
                                        <?php $i++;
                                        endforeach; ?>

                                    </ul>
                                </div>

                            </div>
                            <div class="col-xl-9 col-12">
                                <div class="tab-content" id="myTabContent">

                                    <?php $i = 1;
                                    foreach ($stages as $stage): ?>

                                        <div class="tab-pane fade <?= ($i == 1 ? 'show active' : '') ?>"
                                            id="stage<?= $stage->id ?>"
                                            role="tabpanel">

                                            <div class="card">
                                                <div class="row no-gutters align-items-center flex-row-reverse">
                                                    <div class="col-lg-12">
                                                        <div class="card-body">
                                                            <div class="answer" style="display: block;">

                                                                <?php if ($stage->id != 4): ?>
                                                                    <!-- NORMAL STAGES CONTENT 1,2,3 -->

                                                                    <?php if (!empty($stage->content1)): ?>
                                                                        <p><?= nl2br($stage->content1) ?></p>
                                                                    <?php endif; ?>

                                                                    <?php if (!empty($stage->content2)): ?>

                                                                        <?php
                                                                        $points = array_filter(
                                                                            array_map('trim', explode('.', $stage->content2))
                                                                        );
                                                                        ?>

                                                                        <ul class="lab-ul">
                                                                            <?php foreach ($points as $p): ?>
                                                                                <li>
                                                                                    <i class="icofont-rounded-double-right"></i>
                                                                                    <?= $p ?>
                                                                                </li>
                                                                            <?php endforeach; ?>
                                                                        </ul>

                                                                    <?php endif; ?>

                                                                    <?php if (!empty($stage->content3)): ?>
                                                                        <p><?= nl2br($stage->content3) ?></p>
                                                                    <?php endif; ?>

                                                                <?php else: ?>
                                                                    <!-- SPECIAL STAGE 4 — IMAGES SECTION -->

                                                                    <?php if (!empty($stage_images)): ?>

                                                                        <?php foreach ($stage_images as $img): ?>

                                                                            <!-- <h3></h3> -->
                                                                            <p><?= htmlspecialchars($img->week_title) ?></p>
                                                                            <div class="row mb-4 align-items-center">

                                                                                <div class="col-md-4 col-sm-12">
                                                                                    <?php if (!empty($img->image)): ?>
                                                                                        <img src="<?= base_url('uploads/' . $img->image) ?>"
                                                                                            style="margin-bottom:20px;border:1px #ccc solid;width:100%;">
                                                                                    <?php endif; ?>
                                                                                </div>

                                                                                <div class="col-md-8 col-sm-12">
                                                                                    <?php
                                                                                    $desc_points = explode('.', $img->description);
                                                                                    ?>

                                                                                    <ul class="lab-ul">
                                                                                        <?php foreach ($desc_points as $p): ?>
                                                                                            <?php if (trim($p) != ''): ?>
                                                                                                <li>
                                                                                                    <i class="icofont-rounded-double-right"></i>
                                                                                                    <?= htmlspecialchars($p) ?>
                                                                                                </li>
                                                                                            <?php endif; ?>
                                                                                        <?php endforeach; ?>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>

                                                                            <hr>

                                                                        <?php endforeach; ?>

                                                                    <?php else: ?>
                                                                        <p class="text-muted">No data available for this stage.</p>
                                                                    <?php endif; ?>

                                                                <?php endif; ?>

                                                            </div>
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

<!-- care section start here -->
<div class="care-section padding-tb">
    <div class="pattan-shape"></div>
    <div class="container">
        <div class="row" style="margin-top:-90px;">
            <div class="col-12">
                <div class="secton-content" style="margin-bottom: 50px;">
                    <span class="section-tag"><?= $for_patient_2nd_section->subtitle ?> </span>
                    <h2 class="section-title">
                        <span class="title-bold"><?= $for_patient_2nd_section->title ?></span>
                    </h2>
                </div>
                <div class="section-wrapper">
                    <div class="row justify-content-center no-gutters align-items-center">
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="care-item">
                                <div class="care-inner">
                                    <div class="care-thumb">
                                        <img src="<?php echo base_url('uploads/' . $for_patient_2nd_section->image1); ?>" alt="pagnency">
                                    </div>
                                    <div class="care-content">
                                        <div class="care-content-top">
                                            <div class="cct-head d-flex flex-wrap align-items-center justify-content-around mb-4">
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">4</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">9</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">13</span>
                                                </div>
                                            </div>
                                            <div class="cct-body d-flex flex-wrap align-items-center justify-content-around">
                                                <span class="cctb-count">1</span>
                                                <span class="cctb-count">2</span>
                                                <span class="cctb-count">3</span>
                                            </div>
                                        </div>
                                        <div class="care-content-bottom d-flex flex-wrap align-items-center justify-content-between">
                                            <span class="ccb-title"><i>1st Trismester</i></span>
                                            <span class="ccb-title"><i>0.4kg - 2.0kg</i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="care-item">
                                <div class="care-inner">
                                    <div class="care-thumb">
                                        <img src="<?php echo base_url('uploads/' . $for_patient_2nd_section->image2); ?>" alt="pagnency">
                                    </div>
                                    <div class="care-content">
                                        <div class="care-content-top">
                                            <div class="cct-head d-flex flex-wrap align-items-center justify-content-around mb-4">
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">4</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">9</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">13</span>
                                                </div>
                                            </div>
                                            <div class="cct-body d-flex flex-wrap align-items-center justify-content-around">
                                                <span class="cctb-count">1</span>
                                                <span class="cctb-count">2</span>
                                                <span class="cctb-count">3</span>
                                            </div>
                                        </div>
                                        <div class="care-content-bottom d-flex flex-wrap align-items-center justify-content-between">
                                            <span class="ccb-title"><i>2nd Trismester</i></span>
                                            <span class="ccb-title"><i>2.0kg - 8.0kg</i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 col-12">
                            <div class="care-item">
                                <div class="care-inner">
                                    <div class="care-thumb">
                                        <img src="<?php echo base_url('uploads/' . $for_patient_2nd_section->image3); ?>" alt="pagnency">
                                    </div>
                                    <div class="care-content">
                                        <div class="care-content-top">
                                            <div class="cct-head d-flex flex-wrap align-items-center justify-content-around mb-4">
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">4</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">9</span>
                                                </div>
                                                <div class="ccth-items">
                                                    <div class="ccth-content">
                                                        <h5>Fetal Development</h5>
                                                        <p>Cabon Levera Then Andn Tha Qual Bwdh Theng Covae Thm Anying Value Cordin</p>
                                                        <a href="#" class="text-btn">Download pdf</a>
                                                    </div>
                                                    <span class="ccth-count">13</span>
                                                </div>
                                            </div>
                                            <div class="cct-body d-flex flex-wrap align-items-center justify-content-around">
                                                <span class="cctb-count">1</span>
                                                <span class="cctb-count">2</span>
                                                <span class="cctb-count">3</span>
                                            </div>
                                        </div>
                                        <div class="care-content-bottom d-flex flex-wrap align-items-center justify-content-between">
                                            <span class="ccb-title"><i>3rd Trismester</i></span>
                                            <span class="ccb-title"><i>8.0kg - 13.6kg</i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- care section ending here -->

<!-- safe actions section start here -->
<section class="safe-actions padding-tb bg-ash section-top-gap-2">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="margin-top:-80px;">
            <div class="col-lg-6 col-12">
                <div class="sa-thumb-part">
                    <div class="safe-thumb">
                        <img src="<?php echo base_url(); ?>assets/images/safe/01.jpg" alt="safe-actions">
                        <div class="shape-icon">
                            <div class="sa-icon sa-green saicon-1">
                                <span class="sa-icon-title">The Good</span>
                            </div>
                            <div class="sa-icon sa-green saicon-2">
                                <img src="<?php echo base_url(); ?>assets/images/safe/green/01.png" alt="green-signal">
                                <div class="saicon-content">
                                    <p>Leafy Greens</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-green saicon-3">
                                <img src="<?php echo base_url(); ?>assets/images/safe/green/02.png" alt="green-signal">
                                <div class="saicon-content">
                                    <p>Approved Tatty Fish</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-green saicon-4">
                                <img src="<?php echo base_url(); ?>assets/images/safe/green/03.png" alt="green-signal">
                                <div class="saicon-content">
                                    <p>Beans & Lentils</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-green saicon-5">
                                <img src="<?php echo base_url(); ?>assets/images/safe/green/04.png" alt="green-signal">
                                <div class="saicon-content">
                                    <p>Beans & Lents</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-red saicon-6">
                                <span class="sa-icon-title">The Bad</span>
                            </div>
                            <div class="sa-icon sa-red saicon-7">
                                <img src="<?php echo base_url(); ?>assets/images/safe/red/01.png" alt="red-signal">
                                <div class="saicon-content">
                                    <p>Quit Smoking</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-red saicon-8">
                                <img src="<?php echo base_url(); ?>assets/images/safe/red/02.png" alt="red-signal">
                                <div class="saicon-content">
                                    <p>Detox From Alcohol </p>
                                </div>
                            </div>
                            <div class="sa-icon sa-red saicon-9">
                                <img src="<?php echo base_url(); ?>assets/images/safe/red/03.png" alt="red-signal">
                                <div class="saicon-content">
                                    <p>Stop Birth Control</p>
                                </div>
                            </div>
                            <div class="sa-icon sa-red saicon-10">
                                <img src="<?php echo base_url(); ?>assets/images/safe/red/04.png" alt="red-signal">
                                <div class="saicon-content">
                                    <p>Excessive Amonuts of Caffeine </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="sa-content-part">
                    <div class="section-header mb-3 text-left">
                        <h2><?= $for_patient_3rd_section->title ?></h2>
                    </div>
                    <p><?= $for_patient_3rd_section->content ?></p>
                    <div class="row">
                        <div class="col-lg-6 col-12">
                            <div class=" safe-list-left">
                                <div class="sa-title">
                                    <h6><i class="icofont-checked"></i><?= $for_patient_3rd_section->left_side_title ?></h6>
                                </div>
                                <ul class="lab-ul">
                                    <?php
                                    if (!empty($for_patient_3rd_section->left_side_content)) {

                                        $items = explode(',', $for_patient_3rd_section->left_side_content);

                                        foreach ($items as $item):
                                            $item = trim($item);
                                    ?>
                                            <li><i class="icofont-check-circled"></i> <?= $item ?></li>
                                    <?php
                                        endforeach;
                                    }
                                    ?>
                                </ul>

                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="safe-list-right">
                                <div class="sa-title">
                                    <h6><i class="icofont-not-allowed"></i><?= $for_patient_3rd_section->right_side_title ?></h6>
                                </div>
                                <ul class="lab-ul">
                                    <?php
                                    if (!empty($for_patient_3rd_section->right_side_content)) {

                                        $items = explode(',', $for_patient_3rd_section->right_side_content);

                                        foreach ($items as $item):
                                            $item = trim($item);
                                    ?>
                                            <li><i class="icofont-close-circled"></i> <?= $item ?></li>
                                    <?php
                                        endforeach;
                                    }
                                    ?>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- safe actions section ending here -->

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