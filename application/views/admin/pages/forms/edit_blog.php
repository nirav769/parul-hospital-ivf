<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="row grid-margin">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Add Blog</h4>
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
            <form class="cmxform" method="POST" enctype="multipart/form-data">
              <fieldset>
                <div class="form-group">
                  <label for="cname">Blog Title</label>
                  <input id="cname" class="form-control" name="bg_title" type="text" required value="<?php echo $blog->bg_title; ?>">
                </div>
                <div class="form-group">
                  <label for="cname">Blog Excerpt</label>

                  <textarea class="form-control" name="bg_excerpt" type="text"><?php echo $blog->bg_excerpt; ?></textarea>
                </div>
                <div class="form-group">
                  <label for="cemail">Blog Description</label>

                  <textarea type="text" id="summernote" name="bg_content" placeholder="Enter your content" class="form-control"><?php echo $blog->bg_content; ?> </textarea>
                </div>
                <div class="form-group">
                  <label for="cemail">Blog Date</label>
                  <input id="cemail" class="form-control" type="date" name="bg_create_date" value="<?php echo $blog->bg_create_date; ?>">
                </div>
                <div class="form-group">
                  <label for="cemail">Title (Page title)</label>
                  <input type="text" name="title" placeholder="Enter your Title" value="<?php echo $blog->title; ?>" class="form-control ">
                </div>
                <div class="form-group">
                  <label for="cemail">Keyword</label>
                  <input type="text" name="keyworld" placeholder="Enter your Keyword" value="<?php echo $blog->keyworld; ?>" class="form-control ">
                </div>
                <div class="form-group">
                  <label for="cemail"> Meta Description</label>
                  <input type="text" name="description" placeholder="Enter your Description" value="<?php echo $blog->description; ?>" class="form-control ">
                </div>

                <div class="form-group">

                  <?php if (!empty($blog->image)): ?>
                    <div style="margin-top:10px;">
                      <p><strong>Old Image:</strong></p>
                      <img src="<?= base_url('uploads/' . $blog->image); ?>"
                        alt="Blog Image"
                        style="width:150px; height:auto; border:1px solid #ddd; padding:4px; border-radius:5px;">
                    </div>
                  <?php endif; ?>
                  <br>
                  <label for="Profile">Blog Pic</label>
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