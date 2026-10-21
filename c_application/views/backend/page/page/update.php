<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/page/update/'.$pageList['id']) ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('meta_keywords') ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-meta_keywords-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php
                                $meta_keywords = json_decode($pageList['meta_keywords'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-meta_keywords-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="meta_keywords[<?= $value['id'] ?>]" value="<?= isset($meta_keywords[$value['id']]) ? set_value('meta_keywords['.$value['id'].']',$meta_keywords[$value['id']]) : set_value('meta_keywords['.$value['id'].']') ?>" placeholder="<?= label('meta_keywords') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('meta_keywords[]', '<div class="error-note">','</div>'); ?>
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
                            <?php
                                $meta_title = json_decode($pageList['meta_title'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-meta_title-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="meta_title[<?= $value['id'] ?>]" value="<?= isset($meta_title[$value['id']]) ? set_value('meta_title['.$value['id'].']',$meta_title[$value['id']]) : set_value('meta_title['.$value['id'].']') ?>" placeholder="<?= label('meta_title') ?>">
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
                            <?php
                                $meta_description = json_decode($pageList['meta_description'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-meta_description-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="meta_description[<?= $value['id'] ?>]" value="<?= isset($meta_description[$value['id']]) ? set_value('meta_description['.$value['id'].']',$meta_description[$value['id']]) : set_value('meta_description['.$value['id'].']') ?>" placeholder="<?= label('meta_description') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('meta_description[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="<?= base_url(get_language().'/dashboard/page/update/'.$pageList['id']) ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
