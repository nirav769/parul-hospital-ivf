
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          
          <div class="row grid-margin">
            <div class="col-lg-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Update Solution</h4>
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
                    
                    <div class="form-group">
                        <label for="cname">Category</label>
                        <select class="form-control" name="cname" id="sid" required>
                            <option value="">Select Category</option>
                                <option <?php if($solution->cname =="PHP") { ?> selected <?php } else {} ?> value="PHP">PHP</option>
                                <option <?php if($solution->cname =="Flutter") { ?> selected <?php } else {} ?> value="Flutter">Flutter</option>
                                <option <?php if($solution->cname =="Python") { ?> selected <?php } else {} ?> value="Python">Python</option>
                                <option <?php if($solution->cname =="React/Node") { ?> selected <?php } else {} ?> value="React/Node">React/Node</option>
                        </select>
                      </div>
                    
                    <fieldset>
                        <div class="form-group">
                        <label for="cname">Name</label>
                        <input  class="form-control" name="name" type="text" required value="<?php echo $solution->name;?>">
                      </div>
                      
                       <div class="form-group">
                        <label for="cname">First Title</label>
                        <input  class="form-control" name="first_title" type="text" required value="<?php echo $solution->first_title;?>">
                      </div>
                      
                        <div class="form-group">
                        <label for="cname">First Paragraph</label>
                        <input  class="form-control" name="first_paragraph" type="text" required value="<?php echo $solution->first_paragraph;?>">
                      </div>
                      
                      <div class="row">
                       <div class="col-md-8">
                       <div class="form-group">
                        <label for="cname">First Image</label>
                        <input  class="form-control" name="first_image" type="file"  value="">
                      </div>
                      </div>
                      <div class="col-md-4">
                           <img src="<?php echo base_url();?>uploads/solution/<?php echo $solution->first_image;?>"  alt="" style="width:50%;"> 
                      </div>
                      </div>
                      
                        <div class="form-group">
                        <label for="cname">Center Title</label>
                        <input  class="form-control" name="center_title" type="text" required value="<?php echo $solution->center_title;?>">
                      </div>
                      
                        <div class="form-group">
                        <label for="cname">Center Paragraph</label>
                        <input  class="form-control" name="center_paragraph" type="text" required value="<?php echo $solution->center_paragraph;?>">
                      </div>
                      
                       <div class="form-group">
                        <label for="cname">Second Title</label>
                        <input  class="form-control" name="second_title" type="text" required value="<?php echo $solution->second_title;?>">
                      </div>

                        <div class="row">
                       <div class="col-md-8">
                       <div class="form-group">
                        <label for="cname">Second Image</label>
                        <input  class="form-control" name="second_image" type="file"  value="">
                      </div>
                      </div>
                      <div class="col-md-4">
                         <img src="<?php echo base_url();?>uploads/solution/<?php echo $solution->second_image;?>"  alt="" style="width:50%;">    
                      </div>
                      </div>

                       <div class="form-group">
                        <label for="cname">Second Paragraph</label>
                        <textarea class="form-control" id="summernote" name="second_paragraph" type="text" value=""> <?php echo $solution->second_paragraph;?></textarea>
                      </div>


                      
                       <div class="form-group">
                        <label for="cname">Third Title</label>
                        <input  class="form-control" name="third_title" type="text" required value="<?php echo $solution->third_title;?>">
                      </div>

                       <div class="row">
                       <div class="col-md-8">
                       <div class="form-group">
                        <label for="cname">Third Image</label>
                        <input  class="form-control" name="third_image" type="file"  value="<?php echo $solution->third_image;?>">
                      </div>
                      </div>
                      <div class="col-md-4">
                       <img src="<?php echo base_url();?>uploads/solution/<?php echo $solution->third_image;?>"  alt="" style="width:50%;"> 
                      </div>
                      </div>
                      
                       <div class="form-group">
                        <label for="cname">Third Paragraph</label>
                        <textarea class="form-control" id="summernote" name="third_paragraph" type="text"><?php echo $solution->third_paragraph;?></textarea>
                      </div>
                      
                      
                      
                       <div class="form-group">
                        <label for="cname">Four Title</label> 
                        <input  class="form-control" name="four_title" type="text" required value="<?php echo $solution->four_title;?>">
                      </div>
                      
                       <div class="row">
                       <div class="col-md-8">
                       <div class="form-group">
                        <label for="cname">Four Image</label>
                        <input  class="form-control" name="four_image" type="file"  value="">
                      </div>
                      </div>
                      <div class="col-md-4">
                          <img src="<?php echo base_url();?>uploads/solution/<?php echo $solution->four_image;?>"  alt="" style="width:50%;"> 
                      </div>
                      </div>

                       <div class="form-group">
                        <label for="cname">Four Paragraph</label>
                        <textarea class="form-control" id="summernote" name="four_paragraph" type="text" value="" ><?php echo $solution->four_paragraph;?></textarea>
                      </div>

                        <div class="form-group">
                        <label for="cemail">Title (Page title)</label>
                        <input type="text" name="title" placeholder="Enter your Title"  value="<?php echo $solution->title; ?>" class="form-control ">
                      </div>
                      <div class="form-group">
                        <label for="cemail">Keyword</label>
                        <input type="text" name="keyworld" placeholder="Enter your Keyword"  value="<?php echo $solution->keyworld; ?>" class="form-control ">
                      </div>
                      <div class="form-group">
                        <label for="cemail"> Meta Description</label>
                        <input type="text" name="description" placeholder="Enter your Description"  value="<?php echo $solution->description; ?>"  class="form-control ">
                      </div>

                      <input class="btn btn-gradient-primary" type="submit" value="Submit">
                    </fieldset>
                  </form>
                </div>
              </div>
            </div>
          </div>
          
        </div>
