<?php
    $moduleGradients = array('grad-blue','grad-pink','grad-purple','grad-cyan','grad-orange','grad-green');
?>
<?php $hasHeroImage = !empty($setting['hero_image']); ?>
<section class="hero<?= $hasHeroImage ? ' hero-split' : '' ?>">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <span class="eyebrow hero-eyebrow reveal"><?= label('home_hero_eyebrow') ?></span>
                <h1 class="reveal">
                    <?= label('home_hero_lead') ?>
                    <span class="hero-gradient"><?= label('home_hero_accent') ?></span>
                </h1>
                <p class="hero-sub reveal"><?= label('home_hero_subtitle') ?></p>
                <div class="hero-cta reveal">
                    <a href="#features" class="btn-ghost btn-lg">
                        <i class="fas fa-arrow-down"></i> <?= label('home_hero_btn_secondary') ?>
                    </a>
                    <a href="<?= flink('contact') ?>" class="btn-primary btn-lg">
                        <?= label('home_hero_btn_primary') ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php if($hasHeroImage):
                $heroAlt = !empty($setting['hero_image_alt']) ? $setting['hero_image_alt'] : label('schema_product_name');
            ?>
            <div class="hero-media reveal">
                <img src="<?= base_url('uploads/'.$setting['hero_image']) ?>"
                     alt="<?= htmlspecialchars($heroAlt) ?>"
                     width="1548" height="886"
                     fetchpriority="high" decoding="async">
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if(!empty($modules)): ?>
<section id="features">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><?= label('home_features_eyebrow') ?></span>
            <h2><?= label('home_features_title') ?></h2>
            <p><?= label('home_features_subtitle') ?></p>
        </div>

        <div class="features-grid">
            <?php foreach(array_slice($modules, 0, 6) as $idx => $mod):
                $grad = $moduleGradients[$idx % count($moduleGradients)];
            ?>
                <a href="<?= flink('modules/'.$mod['slug']) ?>" class="glass feature-card reveal">
                    <div class="feature-icon <?= $grad ?>"><i class="fas <?= htmlspecialchars($mod['icon_class']) ?>"></i></div>
                    <h3><?= htmlspecialchars($mod['name']) ?></h3>
                    <p><?= htmlspecialchars($mod['description']) ?></p>
                    <span class="feature-link"><?= label('home_features_explore') ?> <i class="fas fa-arrow-right"></i></span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if(count($modules) > 6): ?>
            <div class="features-more reveal">
                <a href="<?= flink('modules') ?>" class="btn-ghost btn-lg">
                    <?= label('home_features_view_all') ?> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if(!empty($steps)): ?>
<section id="how">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><?= label('home_steps_eyebrow') ?></span>
            <h2><?= label('home_steps_title') ?></h2>
            <p><?= label('home_steps_subtitle') ?></p>
        </div>

        <div class="steps">
            <?php foreach($steps as $step): ?>
                <div class="glass step reveal">
                    <div class="step-icon"><i class="fas <?= htmlspecialchars($step['icon_class']) ?>"></i></div>
                    <h3><?= htmlspecialchars($step['title']) ?></h3>
                    <p><?= htmlspecialchars($step['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if(!empty($benefits)): ?>
<section id="benefits">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><?= label('home_benefits_eyebrow') ?></span>
            <h2><?= label('home_benefits_title') ?></h2>
        </div>

        <div class="benefits">
            <?php foreach($benefits as $ben): ?>
                <div class="glass benefit-card reveal">
                    <div class="b-icon <?= htmlspecialchars($ben['gradient']) ?>"><i class="fas <?= htmlspecialchars($ben['icon_class']) ?>"></i></div>
                    <div>
                        <h3><?= htmlspecialchars($ben['title']) ?></h3>
                        <p><?= htmlspecialchars($ben['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-final">
    <div class="container">
        <div class="cta-box reveal">
            <span class="eyebrow"><?= label('home_cta_eyebrow') ?></span>
            <h2><?= label('home_cta_title') ?></h2>
            <p><?= label('home_cta_subtitle') ?></p>
            <div class="cta-actions">
                <a href="<?= flink('contact') ?>" class="btn-primary btn-lg"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
