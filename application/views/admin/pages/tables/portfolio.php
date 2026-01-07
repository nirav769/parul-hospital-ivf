

      <!-- partial -->

      <div class="main-panel">

        <div class="content-wrapper">

          <div class="card">

            <div class="card-body">

              <h4 class="card-title">Portfolio Table</h4>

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

                         
                            <th>Portfolio Image</th>

                            <th>Portfolio Title</th>
                            
                            <th>Portfolio Category</th>

                  

                            <th>Actions</th>

                        </tr>

                      </thead>

                      <tbody>

						<?php 

						$no=0;

						foreach ($portfolios as $portfolio):

						$no=$no+1;

						?>

						<tr>

						  <td><?php echo $no; ?></td>

						  <td><img src="<?php echo base_url(); ?>uploads/portfolio/<?php echo $portfolio->pimage; ?>" height="100" width="100"></td>

						  <td><?php echo $portfolio->pname; ?></td>
                           
                         <?php $cat = $this->db->get_where('categories', array('id' => $portfolio->cname), 1)->row(); ?>  
                          <td><?php echo (!empty($cat)) ? $cat->cname : " "; ?></td>

						  

						  <td>

						  <a href="<?php echo base_url('admin/edit_portfolio/'.$portfolio->id); ?>" class="btn btn-outline-primary">Edit</a>

						  

						  <a href="<?php echo base_url('admin/delete_portfolio/'.$portfolio->id); ?>" class="btn btn-outline-danger">Delete</a>

						  </td>

						</tr>

						<?php endforeach; ?>

						

                      </tbody>

					  <tfoot>

                         <tr>

                            <th>No #</th>

                         
                            <th>Portfolio Image</th>

                            <th>Portfolio Title</th>

                            <th>Portfolio Category</th>

                            <th>Actions</th>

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

 