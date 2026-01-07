<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">All Appointments</h4>

                        <div class="table-responsive">
                            <table id="order-listing" class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Mobile</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                        <th>Requested On</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($appointments as $a): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $a->name; ?></td>
                                            <td><?= $a->email; ?></td>
                                            <td><?= $a->mobile; ?></td>
                                            <td><?= date("d-m-Y", strtotime($a->date)); ?></td>
                                            <td style="max-width:300px; white-space:normal;"><?= $a->message; ?></td>
                                            <td><?= date("d-m-Y h:i A", strtotime($a->added_on)); ?></td>

                                        </tr>
                                    <?php endforeach; ?>

                                    <?php if (empty($appointments)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No Appointments Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>


        </div>
    </div>