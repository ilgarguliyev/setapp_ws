<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
        </div>
        <div class="card-body">
            <div class="panel-overview">
                <div class="panel-overview-card">
                    <div class="panel-overview-value"><?= (int) $overview['module_total'] ?></div>
                    <div class="panel-overview-label"><?= label('modules') ?></div>
                </div>
                <div class="panel-overview-card">
                    <div class="panel-overview-value"><?= (int) $overview['solution_total'] ?></div>
                    <div class="panel-overview-label"><?= label('solutions') ?></div>
                </div>
                <div class="panel-overview-card">
                    <div class="panel-overview-value"><?= (int) $overview['faq_total'] ?></div>
                    <div class="panel-overview-label"><?= label('faq') ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .panel-overview{ display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px; }
    .panel-overview-card{ padding:22px 20px; border-radius:12px; background:#f6f4fa; border:1px solid #ece7f2; text-align:center; }
    .panel-overview-value{ font-size:32px; font-weight:700; color:#601853; line-height:1.1; }
    .panel-overview-label{ margin-top:6px; font-size:13px; color:#6c6479; text-transform:uppercase; letter-spacing:.5px; }
</style>
