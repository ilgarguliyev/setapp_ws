<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
            <a href="<?= base_url(get_language().'/dashboard/language/create') ?>"><i class="far fa-plus-square"></i></a>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('status') ?></th>
                        <th><?= label('name') ?></th>
                        <th><?= label('default') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listLanguage as $key => $value): ?>
                        <tr>
                            <td>
                                <label class="switch-status">
                                    <input type="checkbox" <?= ($value['status']) ? 'checked' : '' ?> data-url="<?= base_url(get_language().'/dashboard/language/status') ?>" data-id="<?= $value['id'] ?>">
                                    <span class="switch-status-slider"></span>
                                </label>
                            </td>
                            <td><?= label($value['name']) ?></td>
                            <td><?= ($value['default'] == 1) ? label('active') : label('deactive') ?></td>
                            <td>
                                <div class="action">
                                    <a href="<?= base_url(get_language().'/dashboard/language/update/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                                    <a href="javascript:void(0)" class="delete-dashboard-table-row" data-url="<?= base_url(get_language().'/dashboard/language/delete/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/trash.png') ?>"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>