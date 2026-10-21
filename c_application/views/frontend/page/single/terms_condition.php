<?php $__crumbs = array(
    $setting['name']         => flink(),
    label('terms_condition') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('legal_eyebrow') ?></span>
        <h1 class="reveal"><?= !empty($terms_condition['title']) ? $terms_condition['title'] : $page['meta_title'] ?></h1>
    </div>
</section>

<?php if(!empty($terms_condition['text'])): ?>
<section class="section-flush">
    <div class="container">
        <div class="glass prose reveal">
            <?= $terms_condition['text'] ?>
        </div>
    </div>
</section>
<?php endif; ?>
