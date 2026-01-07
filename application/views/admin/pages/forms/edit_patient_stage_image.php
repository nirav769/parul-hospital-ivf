<div class="main-panel">
    <div class="content-wrapper">

        <h4 class="card-title">Edit Stage Image</h4>

        <form method="POST" enctype="multipart/form-data">

            <!-- Current Image -->
            <div class="form-group">
                <label>Current Image</label><br>
                <img src="<?= base_url('uploads/' . $item->image); ?>"
                    width="250"
                    class="rounded border shadow-sm mb-3">
            </div>

            <!-- Upload New Image -->
            <div class="form-group">
                <label>Change Image (optional)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- Week Title -->
            <div class="form-group">
                <label>Week Title</label>
                <input type="text" name="week_title"
                    value="<?= $item->week_title; ?>"
                    class="form-control">
            </div>

            <!-- Description (Plain Text) -->
            <div class="form-group">
                <label>Description </label>
                <textarea name="description"
                    id="summernote"
                    rows="4"
                    class="form-control"><?= $item->description; ?></textarea>
            </div>



            <button type="submit" class="btn btn-gradient-primary mt-3">
                Update Data
            </button>

        </form>

    </div>
</div>