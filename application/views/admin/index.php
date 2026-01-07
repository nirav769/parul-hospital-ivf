<div class="main-panel">
  <div class="content-wrapper">
    <div class="row">


      <div class="col-12 col-sm-6 col-xl-3 grid-margin">
        <div class="card">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
              <div>
                <h4>Blogs</h4>
                <h4 class="text-white mt-3"><?php $querya = $this->db->query('SELECT * FROM blog');
                                            echo $querya->num_rows(); ?></h4>
              </div>
              <div class="icon-box icon-box-bg-image-danger">
                <i class="ti-pie-chart gradient-card-icon"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="col-12 col-sm-6 col-xl-3 grid-margin">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                    <div>
                      <h4>Portfolio </h4>
                      <h4 class="text-white mt-3"><?php $querya = $this->db->query('SELECT * FROM portfolio ');
                                                  echo $querya->num_rows(); ?></h4>
                    </div>
                    <div class="icon-box icon-box-bg-image-danger">
                      <i class="ti-pie-chart gradient-card-icon"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>-->
      <!--<div class="col-12 col-sm-6 col-xl-3 grid-margin">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                    <div>
                      <h4>Logo </h4>
                      <h4 class="text-white mt-3"><?php $querya = $this->db->query('SELECT * FROM slider_logo ');
                                                  echo $querya->num_rows(); ?></h4>
                    </div>
                    <div class="icon-box icon-box-bg-image-danger">
                      <i class="ti-pie-chart gradient-card-icon"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>-->
      <!--<div class="col-12 col-sm-6 col-xl-3 grid-margin">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                    <div>
                      <h4>Services </h4>
                      <h4 class="text-white mt-3"><?php $querya = $this->db->query('SELECT * FROM services ');
                                                  echo $querya->num_rows(); ?></h4>
                    </div>
                    <div class="icon-box icon-box-bg-image-danger">
                      <i class="ti-pie-chart gradient-card-icon"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>-->

    </div>

  </div>