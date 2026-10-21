<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('logo') ?></th>
                        <th><?= label('logo_alt') ?></th>
                        <th><?= label('white_logo') ?></th>
                        <th><?= label('white_logo_alt') ?></th>
                        <th><?= label('login_image') ?></th>
                        <th><?= label('email') ?></th>
                        <th><?= label('phone') ?></th>
                        <th><?= label('whatsapp') ?></th>
                        <th><?= label('name') ?></th>
                        <th><?= label('address') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= ($setting['logo']) ? '<a data-fancybox="logo" href="'.base_url('uploads/'.$setting['logo']).'"><img src="'.base_url('uploads/'.$setting['logo']).'"></a>' : '' ?></td>
                        <td><?= $setting['logo_alt'] ?></td>
                        <td><?= ($setting['white_logo']) ? '<a data-fancybox="white_logo" href="'.base_url('uploads/'.$setting['white_logo']).'"><img src="'.base_url('uploads/'.$setting['white_logo']).'"></a>' : '' ?></td>
                        <td><?= $setting['white_logo_alt'] ?></td>
                        <td><?= ($setting['login_image']) ? '<a data-fancybox="login_image" href="'.base_url('uploads/'.$setting['login_image']).'"><img src="'.base_url('uploads/'.$setting['login_image']).'"></a>' : '' ?></td>
                        <td><?= $setting['email'] ?></td>
                        <td><?= $setting['phone'] ?></td>
                        <td><?= $setting['whatsapp'] ?></td>
                        <td><?= $setting['name'] ?></td>
                        <td><?= $setting['address'] ?></td>
                        <td>
                            <div class="action">
                                <a href="<?= base_url(get_language().'/dashboard/setting/update') ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>