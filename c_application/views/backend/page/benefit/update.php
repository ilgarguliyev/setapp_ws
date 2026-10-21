<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/benefit/update/'.$benefit['id']) ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('icon_class').' * (Font Awesome — e.g. fa-stopwatch)' ?></label>
                        <input type="text" class="form-control" name="icon_class" maxlength="50" value="<?= set_value('icon_class',$benefit['icon_class']) ?>" placeholder="fa-check" required>
                        <?= form_error('icon_class', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('gradient').' * (grad-blue, grad-purple, grad-pink, grad-cyan, grad-orange, grad-green)' ?></label>
                        <select class="form-control" name="gradient" required>
                            <?php foreach(['grad-blue','grad-purple','grad-pink','grad-cyan','grad-orange','grad-green','grad-brand'] as $g): ?>
                                <option value="<?= $g ?>" <?= set_select('gradient',$g,$benefit['gradient'] === $g) ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= form_error('gradient', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority',$benefit['priority']) ?>" placeholder="<?= label('priority') ?>">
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
                                $title = json_decode($benefit['title'], true);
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
                                $text = json_decode($benefit['text'], true);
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
                    <a href="<?= base_url(get_language().'/dashboard/benefit/update/'.$benefit['id']) ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>
