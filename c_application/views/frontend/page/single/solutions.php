<?php
    $solutionGradients = array('grad-brand','grad-purple','grad-pink','grad-blue','grad-cyan','grad-green');
?>
<?php $__crumbs = array(
    $setting['name']       => flink(),
    label('nav_solutions') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('solutions_eyebrow') ?></span>
        <h1 class="reveal"><?= label('solutions_title_lead') ?> <span class="hero-gradient"><?= label('solutions_title_accent') ?></span></h1>
        <p class="reveal"><?= label('solutions_subtitle') ?></p>
        <div class="hero-cta reveal">
            <a href="<?= flink('contact') ?>" class="btn-primary"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php if(!empty($solutions)): ?>
<section>
    <div class="container">
        <div class="features-grid">
            <?php foreach($solutions as $idx => $sol):
                $grad = $solutionGradients[$idx % count($solutionGradients)];
            ?>
                <div class="glass feature-card reveal">
                    <div class="feature-icon <?= $grad ?>"><i class="fas <?= htmlspecialchars($sol['icon_class'] ?: 'fa-cube') ?>"></i></div>
                    <h3><?= htmlspecialchars($sol['name']) ?></h3>
                    <p><?= htmlspecialchars($sol['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-final">
    <div class="container">
        <div class="cta-box reveal">
            <h2><?= label('solutions_cta_title') ?></h2>
            <p><?= label('solutions_cta_subtitle') ?></p>
            <div class="cta-actions">
                <a href="<?= flink('contact') ?>" class="btn-primary btn-lg"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
