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
            <h2 class="title">Blog</h2>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blog</li>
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

<section class="section-top-gap-100">
  <div class="container">

    <?php foreach ($blogs as $blog): ?>
      <div class="row mb-5 p-4" style="background:#fff; border-radius:10px; box-shadow:0 2px 15px rgba(0,0,0,0.1);">

        <!-- LEFT SIDE IMAGE -->
        <div class="col-lg-4 col-md-5 col-sm-12 mb-3">
          <div class="stack twisted" style="width:100%; margin:0;">
            <img src="<?= base_url('uploads/' . $blog->image); ?>"
              alt="<?= $blog->bg_title; ?>"
              style="width:100%; border-radius:10px;">
          </div>
        </div>

        <!-- RIGHT SIDE CONTENT -->
        <div class="col-lg-8 col-md-7 col-sm-12">

          <!-- Title -->
          <h3 style="font-size:28px; font-weight:700; color:#1c1c1c;">
            <?= $blog->bg_title != '' ? $blog->bg_title : $blog->title; ?>
          </h3>

          <!-- Date -->
          <p style="font-size:14px; color:#7c7c7c; margin-bottom:15px;">
            <i class="icofont-calendar"></i>
            <?= date("d M, Y", strtotime($blog->bg_create_date)); ?>
          </p>

          <!-- Keywords -->
          <?php if ($blog->keyworld != ""): ?>
            <p style="font-size:14px; color:#444; margin-top:5px;">
              <strong>Keywords:</strong> <?= $blog->keyworld; ?>
            </p>
          <?php endif; ?>

          <!-- Excerpt -->
          <?php if ($blog->bg_excerpt != ""): ?>
            <p style="font-size:16px; color:#555; margin-top:15px; line-height: 1.6;">
              <?= $blog->bg_excerpt; ?>
            </p>
          <?php endif; ?>

          <!-- Description -->
          <p style="font-size:16px; color:#333; margin-top:15px; text-align:justify; line-height: 1.7;">
            <?= nl2br($blog->description); ?>
          </p>

          <!-- Full Content -->
          <p style="font-size:16px; color:#333; margin-top:15px; text-align:justify; line-height: 1.7;">
            <?= nl2br($blog->bg_content); ?>
          </p>

        </div>

      </div>

      <hr style="border-top:1px solid #eee; margin:40px 0;">

    <?php endforeach; ?>

  </div>
</section>