<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <?php if ($this->session->flashdata('success_msg')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h4 class="card-title">Fertility Center Records</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered">

                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Image</th>
                                        <th>Heading</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1;
                                    foreach ($centers as $c): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?php if ($c->image): ?>
                                                    <img src="<?= base_url('uploads/' . $c->image); ?>" width="150" class="border rounded">
                                                <?php else: ?>
                                                    No Image
                                                <?php endif; ?>
                                            </td>

                                            <td><?= $c->heading; ?></td>

                                            <td style="max-width:350px; white-space:normal;">
                                                <?= $c->description; ?>
                                            </td>

                                            <td>
                                                <a href="<?= base_url('admin/edit_fertility_center/' . $c->id); ?>"
                                                    class="btn btn-outline-primary btn-sm">Edit</a>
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