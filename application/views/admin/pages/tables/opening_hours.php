<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Opening Hours</h4>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Morning</th>
                                    <th>Evening</th>
                                </tr>
                            </thead>
                            <tbody>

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
                                    <tr>
                                        <td><?= $day ?></td>
                                        <td><?= $hours->{$short . '_morning'} ?></td>
                                        <td><?= $hours->{$short . '_evening'} ?></td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                        <br>
                        <a href="<?= base_url('admin/edit_opening_hours'); ?>" class="btn btn-outline-primary">Edit</a>

                    </div>
                </div>
            </div>
        </div>