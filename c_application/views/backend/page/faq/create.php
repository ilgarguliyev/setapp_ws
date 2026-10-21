<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/faq/create') ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('question').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-question-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>            
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-question-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="question[<?= $value['id'] ?>]" value="<?= set_value('question['.$value['id'].']') ?>" placeholder="<?= label('question') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('question[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <div class="lang-space"></div>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority'); ?>" placeholder="<?= label('priority') ?>">
                    </div>
                    <div id="fullEditor" class="form-group">
                        <label><?= label('answer').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-answer-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>            
                        </ul>
                        <div class="tab-content">
                            <?php foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-answer-<?= $value['id'] ?>">
                                    <textarea id="textEditor[<?= $value['id'] ?>]" rows="3" class="form-control" name="answer[<?= $value['id'] ?>]" placeholder="<?= label('answer') ?>"><?= set_value('answer['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('answer[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <button type="submit" class="btn btn-custom"><?= label('create') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>