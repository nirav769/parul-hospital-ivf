<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Our Mission Section</h4>

                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Information</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 0;
                                    if (!empty($missions)) {
                                        foreach ($missions as $m) {
                                            $no++; ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $m->about_our_mission_title; ?></td>
                                                <td><?= $m->about_our_mission_description; ?></td>
                                                <td><?= $m->about_our_mission_information; ?></td>
                                                <td>
                                                    <?php if ($m->about_our_mission_image): ?>
                                                        <img src="<?= base_url('uploads/' . $m->about_our_mission_image); ?>" height="150" width="250"
                                                            class="rounded shadow-sm border">
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="<?= base_url('admin/edit_our_mission/' . $m->id); ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No Records Found</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>