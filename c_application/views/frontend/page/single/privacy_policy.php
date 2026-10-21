<?php $__crumbs = array(
    $setting['name']        => flink(),
    label('privacy_policy') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('legal_eyebrow') ?></span>
        <h1 class="reveal"><?= !empty($privacy_policy['title']) ? $privacy_policy['title'] : $page['meta_title'] ?></h1>
    </div>
</section>

<?php if(!empty($privacy_policy['text'])): ?>
<section class="section-flush">
    <div class="container">
        <div class="glass prose reveal">
            <?= $privacy_policy['text'] ?>
        </div>
    </div>
</section>
<?php endif; ?>
