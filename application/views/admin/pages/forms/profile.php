
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row grid-margin">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">User Update</h4>
				  <?php
				  $success_msg= $this->session->flashdata('success_msg');
				  $error_msg= $this->session->flashdata('error_msg');

				  if($success_msg){
					?>
					<div class="alert alert-success" role="alert">
						<?php echo $success_msg; ?>
                    </div>
				  <?php
				  }
				  if($error_msg){
					?>
					  <div class="alert alert-danger" role="alert">
						<?php echo $error_msg; ?>
					  </div>
					<?php
				  }
				?>
                  <form class="cmxform" method="POST" enctype="multipart/form-data">
                    <fieldset>
                      <div class="form-group">
                        <label for="cname">Name</label>
                        <input id="cname" class="form-control" name="name" type="text" required value="<?php echo $users->name; ?>">
                      </div>
                      <div class="form-group">
                        <label for="cemail">E-Mail</label>
                        <input id="cemail" class="form-control" type="email" name="email" required value="<?php echo $users->email; ?>">
                      </div>

                      <input class="btn btn-gradient-primary" type="submit" value="Submit">
                    </fieldset>
                  </form>
                </div>
              </div>
            </div>
          </div>
          
        </div>
