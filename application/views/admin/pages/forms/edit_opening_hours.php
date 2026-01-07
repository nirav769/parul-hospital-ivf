<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Opening Hours</h4>

                        <?php if ($this->session->flashdata('success_msg')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
                        <?php endif; ?>

                        <form method="POST">

                            <?php
                            $days = [
                                'mon' => 'Monday',
                                'tue' => 'Tuesday',
                                'wed' => 'Wednesday',
                                'thu' => 'Thursday',
                                'fri' => 'Friday',
                                'sat' => 'Saturday',
                                'sun' => 'Sunday'
                            ];
                            ?>

                            <?php foreach ($days as $short => $day): ?>
                                <div class="form-group">
                                    <label><?= $day ?> Morning</label>
                                    <input type="text" name="<?= $short ?>_morning"
                                        value="<?= $hours->{$short . '_morning'} ?>"
                                        class="form-control">
                                </div>

                                <div class="form-group">
                                    <label><?= $day ?> Evening</label>
                                    <input type="text" name="<?= $short ?>_evening"
                                        value="<?= $hours->{$short . '_evening'} ?>"
                                        class="form-control">
                                </div>
                                <hr>
                            <?php endforeach; ?>

                            <button type="submit" class="btn btn-gradient-primary">Update</button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>