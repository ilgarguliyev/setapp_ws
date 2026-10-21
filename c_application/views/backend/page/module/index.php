<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
            <a href="<?= base_url(get_language().'/dashboard/module/create') ?>"><i class="far fa-plus-square"></i></a>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('icon_class') ?></th>
                        <th><?= label('name') ?></th>
                        <th><?= label('slug') ?></th>
                        <th><?= label('description') ?></th>
                        <th><?= label('priority') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($modules as $key => $value): ?>
                        <tr>
                            <td><i class="fas <?= htmlspecialchars($value['icon_class']) ?>"></i> <code><?= htmlspecialchars($value['icon_class']) ?></code></td>
                            <td><?= $value['name'] ?></td>
                            <td><?= $value['slug'] ?></td>
                            <td><?= $value['description'] ?></td>
                            <td><?= $value['priority'] ?></td>
                            <td>
                                <div class="action">
                                    <a href="<?= base_url(get_language().'/dashboard/module/update/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                                    <a href="javascript:void(0)" class="delete-dashboard-table-row" data-url="<?= base_url(get_language().'/dashboard/module/delete/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/trash.png') ?>"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>