<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
            <a href="<?= base_url(get_language().'/dashboard/admin/create') ?>"><i class="far fa-plus-square"></i></a>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('status') ?></th>
                        <th><?= label('privilege') ?></th>
                        <th><?= label('email') ?></th>
                        <th><?= label('fullname') ?></th>
                        <th><?= label('image') ?></th>
                        <th><?= label('phone') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($adminList as $key => $value): ?>
                        <tr>
                            <td>
                                <label class="switch-status">
                                    <input type="checkbox" <?= ($value['status']) ? 'checked' : '' ?> data-url="<?= base_url(get_language().'/dashboard/admin/status') ?>" data-id="<?= $value['id'] ?>">
                                    <span class="switch-status-slider"></span>
                                </label>
                            </td>
                            <td><?= ($value['privilege'] == 1) ? label('admin') : label('user') ?></td>
                            <td><?= $value['email'] ?></td>
                            <td><?= $value['fullname'] ?></td>
                            <td><?= ($value['image']) ? '<a data-fancybox="'.$value['id'].'" href="'.base_url('uploads/admin/'.$value['image']).'"><img src="'.base_url('uploads/admin/'.$value['image']).'"></a>' : '' ?></td>
                            <td><?= $value['phone'] ?></td>
                            <td>
                                <div class="action">
                                    <a href="<?= base_url(get_language().'/dashboard/admin/update/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                                    <a href="javascript:void(0)" class="delete-dashboard-table-row" data-url="<?= base_url(get_language().'/dashboard/admin/delete/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/trash.png') ?>"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table> 
        </div>
    </div>
</section>