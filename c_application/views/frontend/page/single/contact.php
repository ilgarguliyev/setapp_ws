<?php $__crumbs = array(
    $setting['name']     => flink(),
    label('nav_contact') => null,
); ?>
<?= breadcrumbJsonLd($__crumbs) ?>
<?= breadcrumbHtml($__crumbs) ?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow reveal"><?= label('contact_eyebrow') ?></span>
        <h1 class="reveal"><?= label('contact_title_lead') ?> <span class="hero-gradient"><?= label('contact_title_accent') ?></span></h1>
        <p class="reveal"><?= label('contact_subtitle') ?></p>
    </div>
</section>

<section class="demo-section-top">
    <div class="container">
        <div class="contact-grid">
            <div class="glass contact-card reveal">
                <div class="c-icon grad-brand"><i class="fas fa-envelope"></i></div>
                <h3><?= label('contact_card_email') ?></h3>
                <a href="mailto:<?= $setting['email'] ?>"><?= $setting['email'] ?></a>
            </div>
            <div class="glass contact-card reveal">
                <div class="c-icon grad-purple"><i class="fas fa-phone"></i></div>
                <h3><?= label('contact_card_phone') ?></h3>
                <a href="tel:<?= preg_replace('/\s+/','',$setting['phone']) ?>"><?= $setting['phone'] ?></a>
            </div>
            <div class="glass contact-card reveal">
                <div class="c-icon grad-pink"><i class="fas fa-map-marker-alt"></i></div>
                <h3><?= label('contact_card_office') ?></h3>
                <span><?= $setting['address'] ?></span>
            </div>
        </div>

        <div class="demo-grid">
            <div class="demo-side reveal">
                <h2><?= label('contact_side_title') ?></h2>
                <p><?= label('contact_side_subtitle') ?></p>
                <?php if(!empty($points)): ?>
                    <ul>
                        <?php foreach($points as $point): ?>
                            <li><i class="fas fa-check"></i> <?= htmlspecialchars($point['text']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <?php $contactStatus = $this->session->flashdata('contact_status'); ?>
            <form id="contact-form" method="post" action="<?= flink('contact') ?>" class="glass demo-form<?= $contactStatus ? '' : ' reveal' ?>">
                <?php if($contactStatus): ?>
                    <div class="demo-alert <?= $contactStatus === 'ok' ? 'ok' : 'err' ?>">
                        <?= htmlspecialchars($this->session->flashdata('contact_message')) ?>
                    </div>
                <?php endif; ?>

                <div class="honeypot" aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden">
                    <input id="hp_field" type="text" name="setapp" tabindex="-1" autocomplete="off" aria-hidden="true">
                </div>

                <div class="row-2">
                    <div class="field">
                        <label for="fullname"><?= label('contact_form_fullname') ?> *</label>
                        <input id="fullname" type="text" name="fullname" value="<?= set_value('fullname') ?>" maxlength="100" required>
                    </div>
                    <div class="field">
                        <label for="email"><?= label('contact_form_email') ?> *</label>
                        <input id="email" type="email" name="email" value="<?= set_value('email') ?>" maxlength="100" required>
                    </div>
                </div>

                <div class="field">
                    <label for="subject"><?= label('contact_form_subject') ?></label>
                    <input id="subject" type="text" name="subject" value="<?= set_value('subject') ?>" maxlength="200">
                </div>

                <div class="field">
                    <label for="message"><?= label('contact_form_message') ?> *</label>
                    <textarea id="message" name="message" rows="5" required><?= set_value('message') ?></textarea>
                </div>

                <div class="submit-row">
                    <button type="submit" class="btn-primary btn-lg"><?= label('contact_form_send') ?> <i class="fas fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php if($contactStatus): ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    var f = document.getElementById('contact-form');
    if(f) f.scrollIntoView({behavior:'smooth', block:'center'});
});
</script>
<?php endif; ?>
