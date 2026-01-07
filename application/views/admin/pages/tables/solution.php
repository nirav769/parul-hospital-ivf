

      <!-- partial -->

      <div class="main-panel">

        <div class="content-wrapper">

              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Solution</h4>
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
				
                  <form class="cmxform" method="POST" action="<?php echo base_url('admin/add_solution');?>">
                    <div class="form-group">
                        <label for="cname">Category</label>
                        <select class="form-control" name="cname" id="sid" required>
                            <option value="">Select Category</option>
                                <option value="PHP">PHP</option>
                                <option value="Flutter">Flutter</option>
                                <option value="Python">Python</option>
                                <option value="React/Node">React/Node</option>
                        </select>
                      </div>
                    <fieldset>
                      <div class="form-group">
                        <label for="cname">Solution Title</label>
                        <input id="cname" class="form-control" name="name" type="text" value="" placeholder="Enter Solution Name" required>
                      </div>
                 
                      <input class="btn btn-gradient-primary" type="submit" value="Submit">
                    </fieldset>
                  </form>
                </div>
              </div>
       


          <div class="card">

            <div class="card-body">

              <h4 class="card-title">Solution Table</h4>

              <div class="row">

                <div class="col-12">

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

                  <div class="table-responsive">

                    <table id="order-listing" class="table">

                      <thead>

                        <tr>

                            <th>No #</th>

                         
                            <th>Name</th>
                            
                            <th>Category</th>

                            <th>Action</th>

                        </tr>

                      </thead>

                      <tbody>

						<?php 

						$no=0;

						foreach ($solution as $sol):

						$no=$no+1;

						?>

						<tr>

						  <td><?php echo $no; ?></td>

						  <td><?php echo $sol->name;?></td>
						  
						   <td><?php echo $sol->cname;?></td>

						  <td>

						  <a href="<?php echo base_url('admin/edit_solution/'.$sol->id); ?>" class="btn btn-outline-primary">Edit</a>
                          <a href="<?php echo base_url('admin/delete_solution/'.$sol->id); ?>" class="btn btn-outline-danger">Delete</a>
						  </td>

						</tr>

						<?php endforeach; ?>

						

                      </tbody>

					  <tfoot>

                        <tr>

                            <th>No #</th>

                            <th>Name</th>
                            
                            <th>Category</th>

                            <th>Action</th>

                        </tr>

                      </tfoot>

                    </table>

                  </div>

                </div>

              </div>

            </div>

          </div>

        </div>

        <!-- content-wrapper ends -->

 