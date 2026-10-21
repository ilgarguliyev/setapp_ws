<?php if(!empty($faq)):
    $faqEntries = array();
    foreach($faq as $item){
        $faqEntries[] = array(
            '@type' => 'Question',
            'name'  => trim(strip_tags($item['question'])),
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text'  => trim(strip_tags($item['answer'])),
            ),
        );
    }
    $faqSchema = array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $faqEntries,
    );
?>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
<?php $__crumbs = array(
    $setting['name'] => flink(),
    label('nav_faq') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('faq_eyebrow') ?></span>
        <h1 class="reveal"><?= label('faq_title_lead') ?> <span class="hero-gradient"><?= label('faq_title_accent') ?></span></h1>
        <p class="reveal">
            <?= label('faq_subtitle') ?>
            <?= label('faq_dont_see') ?>
            <a href="<?= flink('contact') ?>"><?= label('faq_get_in_touch') ?></a>.
        </p>
    </div>
</section>

<section class="section-flush">
    <div class="container">
        <?php if(!empty($faq)): ?>
            <div class="faq-list">
                <?php foreach($faq as $key => $item): ?>
                    <details class="glass faq-item reveal" <?= $key === 0 ? 'open' : '' ?>>
                        <summary><?= $item['question'] ?></summary>
                        <p><?= $item['answer'] ?></p>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="glass prose prose-center reveal">
                <p><?= label('faq_empty') ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="cta-final">
    <div class="container">
        <div class="cta-box reveal">
            <h2><?= label('faq_cta_title') ?></h2>
            <p><?= label('faq_cta_subtitle') ?></p>
            <div class="cta-actions">
                <a href="<?= flink('contact') ?>" class="btn-primary btn-lg"><?= label('cta_contact_us') ?> <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
