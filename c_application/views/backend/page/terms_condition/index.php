<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('title') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $terms_condition['title'] ?></td>
                        <td>
                            <div class="action">
                                <a href="<?= base_url(get_language().'/dashboard/terms_condition/update') ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>  
        </div>
    </div>
</section>