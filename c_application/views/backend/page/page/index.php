<section class="content">
    <div class="card">
        <div class="card-header">
            <h6><?= $page ?></h6>
        </div>
        <div class="card-body">
            <table id="dashboard-table" class="table table-hover table-responsive nowrap">
                <thead>
                    <tr>
                        <th><?= label('page') ?></th>
                        <th><?= label('meta_keywords') ?></th>
                        <th><?= label('meta_title') ?></th>
                        <th><?= label('meta_description') ?></th>
                        <th><?= label('action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pageList as $key => $value): ?>
                        <tr>
                            <td><?= label($value['page']) ?></td>
                            <td><?= $value['meta_keywords'] ?></td>
                            <td><?= $value['meta_title'] ?></td>
                            <td><?= $value['meta_description'] ?></td>
                            <td>
                                <div class="action">
                                    <a href="<?= base_url(get_language().'/dashboard/page/update/'.$value['id']) ?>"><img src="<?= base_url('public/backend/images/edit.png') ?>"></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>  
        </div>
    </div>
</section>