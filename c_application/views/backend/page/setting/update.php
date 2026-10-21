<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page; ?></h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url(get_language().'/dashboard/setting/update') ?>" method="post">
                <div class="form-content">
                    <div class="form-group">
                        <label><?= label('logo').' *' ?></label>
                        <div class="upload-file">
                            <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                            <input id="uploadFile" type="file" class="upload-input" data-path="<?= 'uploads/' ?>">
                            <input type="hidden" name="logo" value="<?= set_value('logo',$settingList['logo']) ?>" required>
                        </div>
                        <div id="uploadedFile">
                            <a href="<?= base_url('uploads/'.set_value('logo',$settingList['logo'])) ?>" target="_blank"><?= label('show_file') ?></a>
                        </div>
                        <?= form_error('logo', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('logo_alt').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-logo_alt-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>            
                        </ul>
                        <div class="tab-content">
                            <?php 
                                $logo_alt = json_decode($settingList['logo_alt'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-logo_alt-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="logo_alt[<?= $value['id'] ?>]" value="<?= isset($logo_alt[$value['id']]) ? set_value('logo_alt['.$value['id'].']',$logo_alt[$value['id']]) : set_value('logo_alt['.$value['id'].']') ?>" placeholder="<?= label('logo_alt') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('logo_alt[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('white_logo').' *' ?></label>
                        <div class="upload-file">
                            <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                            <input id="uploadFile" type="file" class="upload-input" data-path="<?= 'uploads/' ?>">
                            <input type="hidden" name="white_logo" value="<?= set_value('white_logo',$settingList['white_logo']) ?>" required>
                        </div>
                        <div id="uploadedFile">
                            <a href="<?= base_url('uploads/'.set_value('white_logo',$settingList['white_logo'])) ?>" target="_blank"><?= label('show_file') ?></a>
                        </div>
                        <?= form_error('white_logo', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('white_logo_alt').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-white_logo_alt-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>            
                        </ul>
                        <div class="tab-content">
                            <?php 
                                $white_logo_alt = json_decode($settingList['white_logo_alt'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-white_logo_alt-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="white_logo_alt[<?= $value['id'] ?>]" value="<?= isset($white_logo_alt[$value['id']]) ? set_value('white_logo_alt['.$value['id'].']',$white_logo_alt[$value['id']]) : set_value('white_logo_alt['.$value['id'].']') ?>" placeholder="<?= label('white_logo_alt') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('white_logo_alt[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('login_image').' *' ?></label>
                        <div class="upload-file">
                            <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                            <input id="uploadFile" type="file" class="upload-input" data-path="<?= 'uploads/' ?>">
                            <input type="hidden" name="login_image" value="<?= set_value('login_image',$settingList['login_image']) ?>" required>
                        </div>
                        <div id="uploadedFile">
                            <a href="<?= base_url('uploads/'.set_value('login_image',$settingList['login_image'])) ?>" target="_blank"><?= label('show_file') ?></a>
                        </div>
                        <?= form_error('login_image', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('hero_image') ?></label>
                        <div class="upload-file">
                            <div class="upload-custom-btn"><?= label('upload_file') ?></div>
                            <input id="uploadFile" type="file" class="upload-input" data-path="<?= 'uploads/' ?>">
                            <input type="hidden" name="hero_image" value="<?= set_value('hero_image',$settingList['hero_image']) ?>">
                        </div>
                        <?php if(set_value('hero_image',$settingList['hero_image'])): ?>
                            <div id="uploadedFile">
                                <a href="<?= base_url('uploads/'.set_value('hero_image',$settingList['hero_image'])) ?>" target="_blank"><?= label('show_file') ?></a>
                            </div>
                        <?php endif; ?>
                        <?= form_error('hero_image', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('hero_image_alt') ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-hero_image_alt-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="tab-content">
                            <?php
                                $hero_image_alt = json_decode($settingList['hero_image_alt'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-hero_image_alt-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="hero_image_alt[<?= $value['id'] ?>]" value="<?= isset($hero_image_alt[$value['id']]) ? set_value('hero_image_alt['.$value['id'].']',$hero_image_alt[$value['id']]) : set_value('hero_image_alt['.$value['id'].']') ?>" placeholder="<?= label('hero_image_alt') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><?= label('email').' *' ?></label>
                        <input type="email" class="form-control" name="email" maxlength="50" value="<?= set_value('email',$settingList['email']) ?>" placeholder="<?= label('email') ?>" required>
                        <?= form_error('email', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('phone').' *' ?></label>
                        <input type="text" class="form-control" name="phone" maxlength="25" value="<?= set_value('phone',$settingList['phone']) ?>" placeholder="<?= label('phone') ?>" required>
                        <?= form_error('phone', '<div class="error-note">','</div>'); ?>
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
                            <?php 
                                $name = json_decode($settingList['name'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-name-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="name[<?= $value['id'] ?>]" value="<?= isset($name[$value['id']]) ? set_value('name['.$value['id'].']',$name[$value['id']]) : set_value('name['.$value['id'].']') ?>" placeholder="<?= label('name') ?>">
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
                            <?php 
                                $description = json_decode($settingList['description'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-description-<?= $value['id'] ?>">
                                    <textarea rows="4" class="form-control" name="description[<?= $value['id'] ?>]" placeholder="<?= label('description') ?>"><?= isset($description[$value['id']]) ? set_value('description['.$value['id'].']',$description[$value['id']]) : set_value('description['.$value['id'].']') ?></textarea>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('description[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('address').' *' ?></label>
                        <ul class="lang-tab">
                            <?php foreach($language as $key => $value): ?>
                                <li class="lang-item">
                                    <a class="lang-link <?= ($key == 0) ? 'active' : '' ?>" href="#tab-address-<?= $value['id'] ?>"><?= label($value['name']) ?></a>
                                </li>
                            <?php endforeach; ?>            
                        </ul>
                        <div class="tab-content">
                            <?php 
                                $address = json_decode($settingList['address'], true);
                                foreach($language as $key => $value): ?>
                                <div class="tab-pane <?= ($key == 0) ? 'active' : '' ?>" id="tab-address-<?= $value['id'] ?>">
                                    <input type="text" class="form-control" name="address[<?= $value['id'] ?>]" value="<?= isset($address[$value['id']]) ? set_value('address['.$value['id'].']',$address[$value['id']]) : set_value('address['.$value['id'].']') ?>" placeholder="<?= label('address') ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?= form_error('address[]', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('whatsapp').' *' ?></label>
                        <input type="text" class="form-control" name="whatsapp" maxlength="50" value="<?= set_value('whatsapp',$settingList['whatsapp']) ?>" placeholder="<?= label('whatsapp') ?>" required>
                        <?= form_error('whatsapp', '<div class="error-note">','</div>'); ?>
                    </div>
                    <div class="form-group">
                        <label><?= label('instagram') ?></label>
                        <input type="text" class="form-control" name="instagram" maxlength="50" value="<?= set_value('instagram',$settingList['instagram']) ?>" placeholder="<?= label('instagram') ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                <a href="<?= base_url(get_language().'/dashboard/setting/update') ?>" class="btn btn-reset"><?= label('reset') ?></a>
                    <button type="submit" class="btn btn-custom"><?= label('update') ?></button>
                </div>
            </form>
        </div>
    </div>
</section>