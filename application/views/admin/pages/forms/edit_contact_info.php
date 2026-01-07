<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Contact Information</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('success_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <!-- Form -->
                        <form method="POST" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Address -->
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" rows="3"><?= $info->address; ?></textarea>
                                </div>

                                <!-- Phone Numbers -->
                                <div class="form-group">
                                    <label>Phone 1</label>
                                    <input type="text" name="phone1" class="form-control" value="<?= $info->phone1; ?>">
                                </div>

                                <div class="form-group">
                                    <label>Phone 2</label>
                                    <input type="text" name="phone2" class="form-control" value="<?= $info->phone2; ?>">
                                </div>

                                <div class="form-group">
                                    <label>Phone 3</label>
                                    <input type="text" name="phone3" class="form-control" value="<?= $info->phone3; ?>">
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" name="email" class="form-control" value="<?= $info->email; ?>">
                                </div>

                                <button type="submit" class="btn btn-gradient-primary mt-3">Update Contact Info</button>

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>