

      <!-- partial -->

      <div class="main-panel">

        <div class="content-wrapper">

          <div class="card">

            <div class="card-body">

              <h4 class="card-title">Metatag Table</h4>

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

                         
                            <th>Name (Page)</th>

                  

                            <th>Actions</th>

                        </tr>

                      </thead>

                      <tbody>

						<?php 

						$no=0;

						foreach ($metatag as $meta):

						$no=$no+1;

						?>

						<tr>

						  <td><?php echo $no; ?></td>

						  <td><?php echo $meta->name;?></td>

						
						  <td>

						  <a href="<?php echo base_url('admin/edit_metatag/'.$meta->id); ?>" class="btn btn-outline-primary">Edit</a>


						  </td>

						</tr>

						<?php endforeach; ?>

						

                      </tbody>

					  <tfoot>

                         <tr>

                            <th>No #</th>

                         
                            <th>Name (Page)</th>

                  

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

 