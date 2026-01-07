<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Add Doctor Degree</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <form class="cmxform" method="POST">
                            <fieldset>

                                <!-- Doctor Dropdown -->
                                <div class="form-group">
                                    <label for="doctor_id">Select Doctor</label>
                                    <select id="doctor_id" name="doctor_id" class="form-control" required>
                                        <option value="">Select Doctor</option>
                                        <?php foreach ($doctors as $d): ?>
                                            <option value="<?= $d->id; ?>"><?= $d->name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Degree -->
                                <div class="form-group">
                                    <label for="degree">Degree</label>
                                    <input id="degree" class="form-control" name="degree"
                                        type="text" required placeholder="Enter Degree">
                                </div>

                                <!-- Submit -->
                                <input class="btn btn-gradient-primary" type="submit" value="Add Degree">

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>