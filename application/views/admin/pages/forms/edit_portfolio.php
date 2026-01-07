
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row grid-margin">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Portfolio</h4>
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
                        <label for="cname">Category</label>
                        <select class="form-control" name="cname">
                            <?php $categories = $this->db->get('categories')->result(); ?>
                            <option>Select Category</option>
                            <?php foreach($categories as $category) { ?>
                                <option value="<?php echo $category->id; ?>" <?php echo ($portfolio->cname == $category->id) ? "selected" : "" ?>><?php echo $category->cname; ?></option>
                            <?php } ?>
                        </select>
                      </div>
                      
                      <div class="form-group">
                        <label for="cname">Portfolio Title</label>
                        <input id="cname" class="form-control" name="pname" type="text" value="<?php echo $portfolio->pname;?>" placeholder="Enter Portfolio Name" required>
                      </div>
                      
                      <div class="form-group">
                        <label for="cname">Site Url</label>
                        <input id="cname" class="form-control" name="link" type="text" value="<?php echo $portfolio->link;?>" placeholder="Enter Site Link" required>
                      </div>
                      
					  <div class="form-group">
                        <label for="Profile">Portfolio Pic</label>
                        <input id="Profile" class="form-control" type="file" name="pimage">
                      </div>
                      <input class="btn btn-gradient-primary" type="submit" value="Submit">
                    </fieldset>
                  </form>
                </div>
              </div>
            </div>
          </div>
          
        </div>
