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
                        <h4 class="card-title">About Us Table</h4>

                        <div class="row">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table id="order-listing" class="table">
                                        <thead>
                                            <tr>
                                                <th>No #</th>
                                                <th>About Image</th>
                                                <th>About Title</th>
                                                <th>About Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;
                                            if (!empty($about_data)) {
                                                foreach ($about_data as $about) {
                                                    $no++;
                                            ?>
                                                    <tr>
                                                        <td><?= $no; ?></td>

                                                        <!-- ✅ Direct Image (Same as Banners Table) -->
                                                        <td>
                                                            <?php if (!empty($about->home_about_image)) : ?>
                                                                <img src="<?= base_url('uploads/' . $about->home_about_image); ?>"
                                                                    height="150" width="250"
                                                                    class="rounded shadow-sm border">
                                                            <?php else : ?>
                                                                <span>No Image</span>
                                                            <?php endif; ?>
                                                        </td>

                                                        <!-- ✅ Title -->
                                                        <td><?= $about->home_about_title; ?></td>

                                                        <!-- ✅ Description -->
                                                        <td style="max-width: 350px; white-space: normal;">
                                                            <?= nl2br(htmlspecialchars($about->home_about_description)); ?>
                                                        </td>

                                                        <!-- ✅ Edit Button -->
                                                        <td>
                                                            <a href="<?= base_url('admin/edit_about/' . $about->id); ?>"
                                                                class="btn btn-outline-primary">Edit</a>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No About Us Data Found</td>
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

        <!-- ✅ Custom CSS -->
        <style>
            .table thead th {
                background: #1f1f1f;
                color: #fff;
                text-transform: uppercase;
                font-size: 13px;
            }

            .table td,
            .table th {
                vertical-align: middle !important;
            }

            .table td {
                color: #ddd;
            }

            .btn-outline-primary {
                border: 1px solid #9a55ff;
                color: #9a55ff;
                border-radius: 5px;
                transition: 0.3s;
            }

            .btn-outline-primary:hover {
                background: linear-gradient(45deg, #da8cff, #9a55ff);
                color: #fff;
                border: none;
            }

            .card {
                background: #111;
                color: #ddd;
                border: 1px solid #222;
                border-radius: 10px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            }

            .card-title {
                color: #fff;
                font-weight: 600;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                padding-bottom: 10px;
                margin-bottom: 20px;
            }

            .alert {
                border-radius: 6px;
            }
        </style>