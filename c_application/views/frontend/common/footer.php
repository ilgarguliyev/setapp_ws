    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?= flink() ?>" class="logo">
                        <?php if(!empty($setting['white_logo'])): ?>
                            <img class="footer-logo-img" src="<?= base_url('uploads/'.$setting['white_logo']) ?>" alt="<?= htmlspecialchars($setting['white_logo_alt'] ?? $setting['name']) ?>" loading="lazy" decoding="async" width="180" height="40">
                        <?php else: ?>
                            <span class="logo-mark"><?= mb_strtoupper(mb_substr($setting['name'] ?: 'S', 0, 1)) ?></span>
                            <span class="logo-text"><?= htmlspecialchars($setting['name']) ?></span>
                        <?php endif; ?>
                    </a>
                    <p class="footer-tag"><?= !empty($setting['description']) ? htmlspecialchars($setting['description']) : label('footer_tagline_default') ?></p>
                    <!-- <div class="footer-social">
                        <?php if(!empty($setting['instagram'])): ?>
                            <a href="<?= htmlspecialchars($setting['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if(!empty($setting['whatsapp'])): ?>
                            <a href="https://wa.me/<?= preg_replace('/\D/','',$setting['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <?php endif; ?>
                    </div> -->
                </div>

                <?php if(!empty($footerModules)):
                    $modCount   = count($footerModules);
                    $modSplit   = (int) ceil($modCount / 2);
                    $modFirst   = array_slice($footerModules, 0, $modSplit);
                    $modSecond  = array_slice($footerModules, $modSplit);
                ?>
                    <div class="footer-col">
                        <h3><?= label('footer_col_modules') ?></h3>
                        <ul>
                            <?php foreach($modFirst as $mod): ?>
                                <li><a href="<?= flink('modules/'.$mod['slug']) ?>"><?= htmlspecialchars($mod['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php if(!empty($modSecond)): ?>
                        <div class="footer-col">
                            <div class="footer-col-spacer" aria-hidden="true"></div>
                            <ul>
                                <?php foreach($modSecond as $mod): ?>
                                    <li><a href="<?= flink('modules/'.$mod['slug']) ?>"><?= htmlspecialchars($mod['name']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="footer-col">
                    <h3><?= label('footer_col_company') ?></h3>
                    <ul>
                        <li><a href="<?= flink('about') ?>"><?= label('footer_link_about') ?></a></li>
                        <li><a href="<?= flink('faq') ?>"><?= label('footer_link_faq') ?></a></li>
                        <li><a href="<?= flink('contact') ?>"><?= label('footer_link_contact') ?></a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3><?= label('footer_col_legal') ?></h3>
                    <ul>
                        <li><a href="<?= flink('terms_condition') ?>"><?= label('footer_link_terms') ?></a></li>
                        <li><a href="<?= flink('privacy_policy') ?>"><?= label('footer_link_privacy') ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; <?= date('Y') ?> <?= htmlspecialchars($setting['name']) ?>. <?= label('all_rights_reserved') ?>.</span>
                <span class="footer-built"><?= label('footer_built') ?></span>
            </div>
        </div>
    </footer>

    <?php if(!empty($setting['phone']) || !empty($setting['whatsapp'])): ?>
        <div class="floating-contact" aria-hidden="false">
            <?php if(!empty($setting['phone'])): ?>
                <a class="floating-contact__btn floating-contact__btn--phone" href="tel:<?= preg_replace('/[^\d+]/','',$setting['phone']) ?>" aria-label="<?= label('nav_contact') ?>">
                    <i class="fas fa-phone-alt"></i>
                </a>
            <?php endif; ?>
            <?php if(!empty($setting['whatsapp'])): ?>
                <a class="floating-contact__btn floating-contact__btn--whatsapp" href="https://wa.me/<?= preg_replace('/\D/','',$setting['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <script>
        var base_url = '<?= base_url() ?>';
    </script>
    <script defer src="<?= base_url('public/frontend/js/script.js'.config_item('cache')) ?>"></script>
</body>
</html>
