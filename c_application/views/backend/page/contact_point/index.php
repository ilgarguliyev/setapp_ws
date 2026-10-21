<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
            <a href="<?= base_url(get_language().'/dashboard/contact_point/create') ?>"><i class="far fa-plus-square"></i></a>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('text') ?></th>
                        <th><?= label('priority') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($points as $key => $value): ?>
                        <tr>
                            <td><?= $value['text'] ?></td>
                            <td><?= $value['priority'] ?></td>
                            <td>
                                <div class="action">
                                    <a href="<?= base_url(get_language().'/dashboard/contact_point/update/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                                    <a href="javascript:void(0)" class="delete-dashboard-table-row" data-url="<?= base_url(get_language().'/dashboard/contact_point/delete/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/trash.png') ?>"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
