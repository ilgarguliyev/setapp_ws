<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/module/create') ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('icon_class').' * (Font Awesome — e.g. fa-bed)' ?></label>
                        <input type="text" class="form-control" name="icon_class" maxlength="50" value="<?= set_value('icon_class','fa-cube') ?>" placeholder="fa-cube" required>
                        <?= form_error('icon_class', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority'); ?>" placeholder="<?= label('priority') ?>">
                    </div>
                    <div class="form-group">
                        <label><?= label('meta_title').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-meta_title-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-meta_title-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="meta_title[<?= $value['id'] ?>]" value="<?= set_value('meta_title['.$value['id'].']') ?>" placeholder="<?= label('meta_title') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('meta_title[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('meta_description').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-meta_description-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-meta_description-<?= $value['id'] ?>">
                                    <textarea rows="2" class="form-control" name="meta_description[<?= $value['id'] ?>]" placeholder="<?= label('meta_description') ?>"><?= set_value('meta_description['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('meta_description[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('slug').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-slug-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-slug-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="slug[<?= $value['id'] ?>]" value="<?= set_value('slug['.$value['id'].']') ?>" placeholder="<?= label('slug') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('slug[]', '<div class="error-note">','</div>'); ?>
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
                                    <input type="text" class="form-control" name="description[<?= $value['id'] ?>]" value="<?= set_value('description['.$value['id'].']') ?>" placeholder="<?= label('description') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('description[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div id="fullEditor" class="form-group">
                        <label><?= label('text') ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-text-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-text-<?= $value['id'] ?>">
                                    <textarea id="textEditor[<?= $value['id'] ?>]" rows="3" class="form-control" name="text[<?= $value['id'] ?>]" placeholder="<?= label('text') ?>"><?= set_value('text['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('create') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>