

      <!-- partial -->

      <div class="main-panel">

        <div class="content-wrapper">

          <div class="card">

            <div class="card-body">

              <h4 class="card-title">Services Table</h4>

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

                            <th>Services Title</th>
                            

                            <th>Pdf</th>
                            
                            <th>Action</th>

                        </tr>

                      </thead>

                      <tbody>

						<?php 

						$no=0;

						foreach ($services as $service):

						$no=$no+1;

						?>

						<tr>

						  <td><?php echo $no; ?></td>

						  <td><?php echo $service->name;?></td>

						  <td><?php echo $service->title; ?></td>


                          <td><a class="btn btn-outline-secondary" href="<?php if($service->pdf !="") { ?><?php echo base_url();?>assets/pdf/<?php echo $service->pdf; ?> <?php }else{ echo"#"; }?>" target="_blank">View Pdf</a></td>
						  

						  <td>

						  <a href="<?php echo base_url('admin/edit_services/'.$service->id); ?>" class="btn btn-outline-primary">Edit</a>

						  

						  

						  </td>

						</tr>

						<?php endforeach; ?>

						

                      </tbody>

					  <tfoot>

                        <tr>

                            <th>No #</th>

                         
                            <th>Name</th>

                            <th>Services Title</th>
                            
                            <th>Pdf</th>
                            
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

 