<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/about_principle/update/'.$principle['id']) ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('icon').' * (Font Awesome class — e.g. fa-bullseye)' ?></label>
                        <input type="text" class="form-control" name="icon" maxlength="50" value="<?= set_value('icon',$principle['icon']) ?>" placeholder="fa-bullseye" required>
                        <?= form_error('icon', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority',$principle['priority']) ?>" placeholder="<?= label('priority') ?>">
                    </div>
                    <div class="form-group">
                        <label><?= label('title').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-title-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php
                                $title = json_decode($principle['title'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-title-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="title[<?= $value['id'] ?>]" value="<?= isset($title[$value['id']]) ? set_value('title['.$value['id'].']',$title[$value['id']]) : set_value('title['.$value['id'].']') ?>" placeholder="<?= label('title') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('title[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('text').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-text-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php
                                $text = json_decode($principle['text'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-text-<?= $value['id'] ?>">
                                    <textarea rows="3" class="form-control" name="text[<?= $value['id'] ?>]" placeholder="<?= label('text') ?>"><?= isset($text[$value['id']]) ? set_value('text['.$value['id'].']',$text[$value['id']]) : set_value('text['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('text[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="<?= base_url(get_language().'/dashboard/about_principle/update/'.$principle['id']) ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
