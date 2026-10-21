<section class="content">
    <div class="card">
        <div class="card-header"> 
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/language/update/'.$updateLanguage['id']) ?>" method="post">
                <div class="form-content">
                   <div class="form-group">
                        <label><?= label('status').' *' ?></label>
                        <div class="form-radio-container">
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="status" value="1" <?= (set_value('status',$updateLanguage['status']) == 1) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('active') ?></label>
                            </div>
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="status" value="0" <?= (set_value('status',$updateLanguage['status']) == 0) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('deactive') ?></label>
                            </div>
                        </div>
                        <?= form_error('status', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('default').' *' ?></label>
                        <div class="form-radio-container">
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="default" value="1" <?= (set_value('default',$updateLanguage['default']) == 1) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('active') ?></label>
                            </div>
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="default" value="0" <?= (set_value('default',$updateLanguage['default']) == 0) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('deactive') ?></label>
                            </div>
                        </div>
                        <?= form_error('default', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>