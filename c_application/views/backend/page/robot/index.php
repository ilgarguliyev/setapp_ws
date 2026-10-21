<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <div class="form-content">
                <div class="form-group">
                    <label><?= label('robot') ?></label>
                    <div class="upload-file">
                        <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                        <input id="uploadRobot" type="file" class="upload-input">
                    </div>
                    <div id="uploadedFile">
                        <a href="<?= base_url('robots.txt') ?>" target="_blank"><?= label('show_file') ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
