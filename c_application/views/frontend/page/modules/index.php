<?php
    $modGradients = array('grad-blue','grad-pink','grad-purple','grad-cyan','grad-orange','grad-green');
?>
<?php $__crumbs = array(
    $setting['name']      => flink(),
    label('nav_modules')  => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('modules_eyebrow') ?></span>
        <h1 class="reveal"><?= label('modules_title_lead') ?> <span class="hero-gradient"><?= label('modules_title_accent') ?></span></h1>
        <p class="reveal"><?= label('modules_subtitle') ?></p>
        <div class="hero-cta reveal">
            <a href="<?= flink('contact') ?>" class="btn-primary"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php if(!empty($modules)): ?>
<section>
    <div class="container">
        <div class="features-grid">
            <?php foreach($modules as $idx => $mod):
                $grad = $modGradients[$idx % count($modGradients)];
            ?>
                <a href="<?= flink('modules/'.$mod['slug']) ?>" class="glass feature-card reveal">
                    <div class="feature-icon <?= $grad ?>"><i class="fas <?= htmlspecialchars($mod['icon_class'] ?: 'fa-cube') ?>"></i></div>
                    <h3><?= htmlspecialchars($mod['name']) ?></h3>
                    <p><?= htmlspecialchars($mod['description']) ?></p>
                    <span class="feature-link"><?= label('home_features_explore') ?> <i class="fas fa-arrow-right"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-final">
    <div class="container">
        <div class="cta-box reveal">
            <h2><?= label('modules_cta_lead') ?></h2>
            <p><?= label('modules_cta_subtitle') ?></p>
            <div class="cta-actions">
                <a href="<?= flink('contact') ?>" class="btn-primary btn-lg"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
