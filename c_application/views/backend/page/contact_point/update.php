<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/contact_point/update/'.$point['id']) ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority',$point['priority']) ?>" placeholder="<?= label('priority') ?>">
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
                                $text = json_decode($point['text'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-text-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="text[<?= $value['id'] ?>]" value="<?= isset($text[$value['id']]) ? set_value('text['.$value['id'].']',$text[$value['id']]) : set_value('text['.$value['id'].']') ?>" placeholder="<?= label('text') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('text[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="<?= base_url(get_language().'/dashboard/contact_point/update/'.$point['id']) ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
