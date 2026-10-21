<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/admin/create') ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('status').' *' ?></label>
                        <div class="form-radio-container">
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="status" value="1" <?= (set_value('status') == NULL || set_value('status')) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('active') ?></label>
                            </div>
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="status" value="0" <?= (set_value('status') == 0) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('deactive') ?></label>
                            </div>
                        </div>
                        <?= form_error('status', '<div class="error-note">','</div>'); ?>
                    </div>    
                    <div class="form-group">
                        <label><?= label('privilege').' *' ?></label>
                        <div class="form-radio-container">
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="privilege" value="1" <?= (set_value('privilege') == NULL || set_value('privilege') == 1) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('admin') ?></label>
                            </div>
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="privilege" value="2" <?= (set_value('privilege') == 2) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('user') ?></label>
                            </div>
                        </div>
                        <?= form_error('privilege', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('email').' *' ?></label>
                        <input type="email" class="form-control" name="email" max-length="50" value="<?= set_value('email'); ?>" placeholder="<?= label('email') ?>" required>
                        <?= form_error('email', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('password').' *' ?></label>
                        <div class="form-password">
                            <input type="password" class="form-control" name="password" placeholder="<?= label('password') ?>" required>
                            <span class="fas fa-eye"></span>
                        </div>
                        <?= form_error('password', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('fullname') ?></label>
                        <input type="text" class="form-control" name="fullname" max-length="50" value="<?= set_value('fullname'); ?>" placeholder="<?= label('fullname') ?>">
                    </div>
                    <div class="form-group">
                        <label><?= label('image') ?></label>
                        <div class="upload-file">
                            <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                            <input id="uploadFile" type="file" class="upload-input" data-path="<?= 'uploads/admin/' ?>">
                            <input type="hidden" name="image" value="<?= set_value('image'); ?>">
                        </div>
                        <div id="uploadedFile">
                            <?php if(set_value('image')){ ?>
                                <a href="<?= base_url('uploads/admin/'.set_value('image')) ?>" target="_blank"><?= label('show_file') ?></a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><?= label('phone') ?></label>
                        <input type="text" class="form-control" name="phone" max-length="25" value="<?= set_value('phone'); ?>" placeholder="<?= label('phone') ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('create') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
