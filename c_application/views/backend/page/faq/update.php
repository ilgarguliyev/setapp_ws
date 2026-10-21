<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/faq/update/'.$faq['id']) ?>" method="post">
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
                            <?php 
                                $question = json_decode($faq['question'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-question-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="question[<?= $value['id'] ?>]" value="<?= isset($question[$value['id']]) ? set_value('question['.$value['id'].']',$question[$value['id']]) : set_value('question['.$value['id'].']') ?>" placeholder="<?= label('question') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('question[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('priority') ?></label>
                        <div class="lang-space"></div>
                        <input type="number" class="form-control" name="priority" min="1" value="<?= set_value('priority',$faq['priority']) ?>" placeholder="<?= label('priority') ?>">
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
                            <?php 
                                $answer = json_decode($faq['answer'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-answer-<?= $value['id'] ?>">
                                    <textarea id="textEditor[<?= $value['id'] ?>]" rows="3" class="form-control" name="answer[<?= $value['id'] ?>]" placeholder="<?= label('answer') ?>"><?= isset($answer[$value['id']]) ? set_value('answer['.$value['id'].']',$answer[$value['id']]) : set_value('answer['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('answer[]', '<div class="error-note">','</div>'); ?>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="<?= base_url(get_language().'/dashboard/faq/update/'.$faq['id']) ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>