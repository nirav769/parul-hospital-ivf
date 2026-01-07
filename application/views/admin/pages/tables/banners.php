<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <!-- ✅ Flash Message Section -->
                    <?php if ($this->session->flashdata('success_msg')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>


                    <?php elseif ($this->session->flashdata('error_msg')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('error_msg'); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>



                    <div class="card-body">
                        <h4 class="card-title">Banners Table</h4>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="order-listing" class="table">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>Banner Image</th>
                                                <th>Banner Title</th>
                                                <th>Banner Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;
                                            if (!empty($banners)) {
                                                foreach ($banners as $banner) {
                                                    $no++;
                                            ?>
                                                    <tr>
                                                        <td><?= $no; ?></td>
                                                        <td>
                                                            <?php if (!empty($banner->home_banner_image)) : ?>
                                                                <img src="<?= base_url('uploads/' . $banner->home_banner_image); ?>"
                                                                    height="150" width="250"
                                                                    class="rounded shadow-sm border">

                                                            <?php else : ?>
                                                                <span>No Image</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= $banner->home_banner_title; ?></td>
                                                        <td style="max-width: 350px; white-space: normal;">
                                                            <?= $banner->home_banner_description; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= base_url('admin/edit_banners/' . $banner->id); ?>" class="btn btn-outline-primary">Edit</a>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No Banners Found</td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>