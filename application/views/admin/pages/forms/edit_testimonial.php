
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row grid-margin">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Testimonial</h4>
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
                        <label for="cname">Testimonial (client name)</label>
                        <input id="cname" class="form-control" name="name" type="text" required value="<?php echo $testimonial->name; ?>">
                      </div>
                      <div class="form-group">
                        <label for="cname">Position (client)t</label>
                        
                        <textarea class="form-control" name="position" type="text"><?php echo $testimonial->position; ?></textarea>
                      </div>
                      <div class="form-group">
                        <label for="cemail">Testimonial Description</label>
                      
                        <textarea type="text" id="summernote" name="description" placeholder="Enter your content" class="form-control"><?php echo $testimonial->description; ?> </textarea>
                      </div>
                      
					  
					  <div class="form-group">
                        <label for="Profile">User Pic</label>
                        <input id="Profile" class="form-control" type="file" name="image">
                      </div>
                      <input class="btn btn-gradient-primary" type="submit" value="Submit">
                    </fieldset>
                  </form>
                </div>
              </div>
            </div>
          </div>
          
        </div>
