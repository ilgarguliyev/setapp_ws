<section class="content">
    <div class="card">
        <div class="card-header"> 
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/language/create') ?>" method="post">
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
                        <label><?= label('default').' *' ?></label>
                        <div class="form-radio-container">
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="default" value="1" <?= (set_value('default')) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('active') ?></label>
                            </div>
                            <div class="form-radio">
                                <input type="radio" class="form-control" name="default" value="0" <?= (set_value('default') == NULL || set_value('default') == 0) ? 'checked' : '' ?> >
                                <span></span>
                                <label><?= label('deactive') ?></label>
                            </div>
                        </div>
                        <?= form_error('default', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div id="fullGroup" class="form-group">
                        <label><?= label('name').' *' ?></label>  
                        <select class="form-control select2" name="name" required>
                            <option value=""><?= label('select') ?></option>
                            <?php foreach($crudLanguage as $key => $value){ ?>
                                <option value="<?= $value['id'] ?>" <?= (set_value('name') == $value['id']) ? 'selected' : '' ?> ><?= label($value['name']) ?></option>
                            <?php } ?>
                        </select>
                        <?= form_error('name', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('create') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>