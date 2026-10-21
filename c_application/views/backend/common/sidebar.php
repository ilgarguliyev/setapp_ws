<main <?= ($this->session->userdata('menu')) ? 'class="deactive"' : ''; ?>>
    <aside>
        <ul class="sidebar-container">
            <li>
                <a href="<?= base_url(get_language().'/dashboard/panel') ?>" class="sidebar-content">
                    <i class="fas fa-tachometer-alt"></i>
                    <span><?= label('dashboard') ?></span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0);" class="sidebar-content">
                    <div class="sidebar-content-left">
                        <i class="fas fa-home"></i>
                        <span><?= label('home_sections') ?></span>
                    </div>
                    <img class="arrow" src="<?= base_url('public/backend/images/arrow.png') ?>">
                </a>
                <div class="dropdown">
                    <ul>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/step') ?>">
                                <i class="fas fa-list-ol"></i>
                                <span><?= label('steps') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/benefit') ?>">
                                <i class="fas fa-star"></i>
                                <span><?= label('benefits') ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a href="<?= base_url(get_language().'/dashboard/module') ?>" class="sidebar-content">
                    <i class="fas fa-th-large"></i>
                    <span><?= label('modules') ?></span>
                </a>
            </li>
            <li>
                <a href="<?= base_url(get_language().'/dashboard/solution') ?>" class="sidebar-content">
                    <i class="fas fa-building"></i>
                    <span><?= label('solutions') ?></span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0);" class="sidebar-content">
                    <div class="sidebar-content-left">
                        <i class="fas fa-info-circle"></i>
                        <span><?= label('about') ?></span>
                    </div>
                    <img class="arrow" src="<?= base_url('public/backend/images/arrow.png') ?>">
                </a>
                <div class="dropdown">
                    <ul>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/about') ?>">
                                <i class="fas fa-align-left"></i>
                                <span><?= label('about_content') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/about_principle') ?>">
                                <i class="fas fa-bullseye"></i>
                                <span><?= label('about_principles') ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a href="<?= base_url(get_language().'/dashboard/faq') ?>" class="sidebar-content">
                    <i class="fas fa-question-circle"></i>
                    <span><?= label('faq') ?></span>
                </a>
            </li>
            <li>
                <a href="<?= base_url(get_language().'/dashboard/contact_point') ?>" class="sidebar-content">
                    <i class="fas fa-address-book"></i>
                    <span><?= label('contact') ?></span>
                </a>
            </li>
            <li>
                <a href="javascript:void(0);" class="sidebar-content">
                    <div class="sidebar-content-left">
                        <i class="fas fa-info-circle"></i>
                        <span><?= label('info') ?></span>
                    </div>
                    <img class="arrow" src="<?= base_url('public/backend/images/arrow.png') ?>">
                </a>
                <div class="dropdown">
                    <ul>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/terms_condition') ?>">
                                <i class="fas fa-handshake"></i>
                                <span><?= label('terms_condition') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/privacy_policy') ?>">
                                <i class="fas fa-user-secret"></i>
                                <span><?= label('privacy_policy') ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li>
                <a href="javascript:void(0);" class="sidebar-content">
                    <div class="sidebar-content-left">
                        <i class="fab fa-google"></i>
                        <span><?= label('seo') ?></span>
                    </div>
                    <img class="arrow" src="<?= base_url('public/backend/images/arrow.png') ?>">
                </a>
                <div class="dropdown">
                    <ul>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/page') ?>">
                                <i class="fas fa-pager"></i>
                                <span><?= label('page') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('sitemap.xml') ?>" target="_blank">
                                <i class="fas fa-sitemap"></i>
                                <span><?= label('sitemap') ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/robot') ?>">
                                <i class="fas fa-robot"></i>
                                <span><?= label('robot') ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
        <p class="copyright">&copy; <?= date('Y') ?> <a href="https://setapp.az" target="_blank">Setapp.az</a> . <?= label('all_rights_reserved') ?></p>
    </aside>
