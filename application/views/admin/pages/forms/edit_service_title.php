<div class="main-panel">
    <div class="content-wrapper">
        <div class="row grid-margin">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">Edit Service Title</h4>

                        <!-- Flash Messages -->
                        <?php if ($this->session->flashdata('error_msg')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error_msg'); ?>
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                            </div>
                        <?php endif; ?>

                        <!-- Form -->
                        <form method="POST" class="cmxform" novalidate>
                            <fieldset>

                                <!-- Title Field -->
                                <div class="form-group">
                                    <label for="title">Service Title</label>
                                    <input
                                        id="title"
                                        type="text"
                                        name="title"
                                        class="form-control"
                                        placeholder="Enter service title"
                                        value="<?= $service_title->title; ?>"
                                        required>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn btn-gradient-primary mt-3">
                                    Update Title
                                </button>

                            </fieldset>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .is-invalid {
        border-color: #e74c3c !important;
        background-color: #fff6f6 !important;
    }

    .invalid-feedback {
        color: #e74c3c;
        font-size: 0.875rem;
    }
</style>