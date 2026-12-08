<?php
    $modGradients = array('grad-blue','grad-pink','grad-purple','grad-cyan','grad-orange','grad-green');
    $others = array();
    foreach($modules as $m){
        if($m['slug'] !== $module['slug']) $others[] = $m;
    }
    $others = array_slice($others, 0, 3);

    $softwareSchema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'SoftwareApplication',
        'name'            => $module['name'],
        'applicationCategory' => 'BusinessApplication',
        'applicationSubCategory' => 'HotelManagementSoftware',
        'operatingSystem' => 'Web',
        'description'     => $module['description'],
        'url'             => flink('modules/'.$module['slug']),
        'isPartOf'        => array(
            '@type' => 'SoftwareApplication',
            'name'  => $setting['name'],
            'url'   => base_url(),
        ),
        'offers' => array(
            '@type' => 'Offer',
            'availability' => 'https://schema.org/InStock',
            'priceCurrency' => 'AZN',
            'url' => flink('contact'),
        ),
    );

?>
<script type="application/ld+json"><?= json_encode($softwareSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php $__crumbs = array(
    $setting['name']     => flink(),
    label('nav_modules') => flink('modules'),
    $module['name']      => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('nav_modules') ?></span>
        <h1 class="reveal"><?= htmlspecialchars(!empty($module['meta_title']) ? $module['meta_title'] : $module['name']) ?></h1>
        <p class="reveal"><?= htmlspecialchars($module['description']) ?></p>
        <div class="hero-cta reveal">
            <a href="<?= flink('contact') ?>" class="btn-primary"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php if(!empty($module['text'])): ?>
<section class="section-flush">
    <div class="container">
        <div class="glass prose reveal">
            <?= $module['text'] ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if(!empty($others)): ?>
<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow"><?= label('modules_pairs_eyebrow') ?></span>
            <h2><?= label('modules_pairs_title') ?></h2>
        </div>
        <div class="pairs">
            <?php foreach($others as $idx => $mod):
                $grad = $modGradients[$idx % count($modGradients)];
            ?>
                <a href="<?= flink('modules/'.$mod['slug']) ?>" class="glass pair-card reveal">
                    <div class="pair-icon <?= $grad ?>"><i class="fas <?= htmlspecialchars($mod['icon_class'] ?: 'fa-cube') ?>"></i></div>
                    <div>
                        <h3><?= htmlspecialchars($mod['name']) ?></h3>
                        <p><?= htmlspecialchars($mod['description']) ?></p>
                    </div>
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
