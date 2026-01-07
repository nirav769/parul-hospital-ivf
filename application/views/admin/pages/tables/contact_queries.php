<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">


            <div class="col">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Contact Form Queries</h4>

                        <div class="table-responsive">
                            <table id="order-listing" class="table">
                                <thead>
                                    <tr>
                                        <th>No #</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Date</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php if (!empty($queries)): ?>
                                        <?php foreach ($queries as $q): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $q->name; ?></td>
                                                <td><?= $q->email; ?></td>
                                                <td><?= $q->subject; ?></td>
                                                <td><?= $q->date; ?></td>
                                                <td style="white-space: normal; max-width: 350px;">
                                                    <?= $q->message; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No Contact Queries Found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>