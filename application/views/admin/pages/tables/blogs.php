<!-- partial -->

<div class="main-panel">

  <div class="content-wrapper">

    <div class="card">

      <div class="card-body">

        <h4 class="card-title">Blogs Table</h4>

        <div class="row">

          <div class="col-12">

            <?php

            $success_msg = $this->session->flashdata('success_msg');

            $error_msg = $this->session->flashdata('error_msg');



            if ($success_msg) {

            ?>

              <div class="alert alert-success" role="alert">

                <?php echo $success_msg; ?>

              </div>

            <?php

            }

            if ($error_msg) {

            ?>

              <div class="alert alert-danger" role="alert">

                <?php echo $error_msg; ?>

              </div>

            <?php

            }

            ?>

            <div class="table-responsive">

              <table id="order-listing" class="table table-bordered">

                <thead>
                  <tr>

                    <th>ID</th>
                    <th>Image</th>
                    <th>Blog Title</th>
                    <th>Excerpt</th>
                    <th>Content</th>
                    <th>Create Date</th>
                    <th>Page Title</th>
                    <th>Keywords</th>
                    <th>Meta Description</th>
                    <th>Actions</th>
                  </tr>
                </thead>

                <tbody>
                  <?php

                  foreach ($blogs as $blog):

                  ?>
                    <tr>

                      <td><?= $blog->id ?></td>

                      <td>
                        <img src="<?= base_url('uploads/' . $blog->image); ?>"
                          height="80" width="80" style="object-fit:cover;border-radius:5px;">
                      </td>

                      <td><?= $blog->bg_title ?></td>

                      <td><?= $blog->bg_excerpt ?></td>

                      <td style="max-width:250px; white-space:normal;">
                        <?= substr(strip_tags($blog->bg_content), 0, 200) ?>...
                      </td>

                      <td><?= $blog->bg_create_date ?></td>

                      <td><?= $blog->title ?></td>

                      <td><?= $blog->keyworld ?></td>

                      <td><?= $blog->description ?></td>

                      <td>
                        <a href="<?= base_url('admin/edit_blog/' . $blog->id); ?>"
                          class="btn btn-outline-primary btn-sm">Edit</a>

                        <a href="<?= base_url('admin/delete_blog/' . $blog->id); ?>"
                          class="btn btn-outline-danger btn-sm"
                          onclick="return confirm('Are you sure want to delete this blog?');">
                          Delete
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>

              </table>
            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- content-wrapper ends -->