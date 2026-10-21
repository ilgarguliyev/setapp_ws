<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/solution/create') ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('icon_class').' * (Font Awesome — e.g. fa-hotel)' ?></label>
                        <input type="text" class="form-control" name="icon_class" maxlength="50" value="<?= set_value('icon_class','fa-cube') ?>" placeholder="fa-cube" required>
                        <?= form_error('icon_class', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority'); ?>" placeholder="<?= label('priority') ?>">
                    </div>
                    <div class="form-group">
                        <label><?= label('name').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-name-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-name-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="name[<?= $value['id'] ?>]" value="<?= set_value('name['.$value['id'].']') ?>" placeholder="<?= label('name') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('name[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('description').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-description-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-description-<?= $value['id'] ?>">
                                    <textarea rows="3" class="form-control" name="description[<?= $value['id'] ?>]" placeholder="<?= label('description') ?>"><?= set_value('description['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('description[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('create') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
