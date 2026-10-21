<?php $__crumbs = array(
    $setting['name']   => flink(),
    label('nav_about') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('about_eyebrow') ?></span>
        <h1 class="reveal"><?= !empty($about['title']) ? $about['title'] : label('about_eyebrow') ?></h1>
    </div>
</section>

<?php if(!empty($about['text'])): ?>
<section class="section-flush">
    <div class="container">
        <div class="glass prose reveal">
            <?= $about['text'] ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if(!empty($principles)): ?>
<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><?= label('about_principles_eyebrow') ?></span>
            <h2><?= label('about_principles_title') ?></h2>
        </div>
        <div class="highlight-grid">
            <?php foreach($principles as $p): ?>
                <div class="glass highlight-card reveal">
                    <div class="h-icon"><i class="fas <?= htmlspecialchars($p['icon']) ?>"></i></div>
                    <h3><?= htmlspecialchars($p['title']) ?></h3>
                    <p><?= htmlspecialchars($p['text']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-final">
    <div class="container">
        <div class="cta-box reveal">
            <h2><?= label('about_cta_title') ?></h2>
            <p><?= label('about_cta_subtitle') ?></p>
            <div class="cta-actions">
                <a href="<?= flink('contact') ?>" class="btn-primary btn-lg"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>