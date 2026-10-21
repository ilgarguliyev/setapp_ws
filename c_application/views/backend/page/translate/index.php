<section class="content translate">
  <div class="card">
    <div class="card-header">
      <h6><?= $page; ?></h6>
    </div>
    <div class="card-body">
      <form action="<?=base_url(get_language() . '/dashboard/translate')?>" method="post">
        <table id="translate-table" class="table table-hover table-responsive nowrap">
          <thead>
            <tr>
              <th><?=label('key')?></th>
              <?php foreach ($language as $key => $value): ?>
                <th><?=$value['code']?></th>
              <?php endforeach?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($translate as $fkey => $fvalue): ?>
              <tr>
                <td scope="row"><?=$fkey?></td>
                <?php foreach ($fvalue as $skey => $svalue): ?>
                  <td><textarea class="text-center" rows="2" cols="40" name="key[<?=$fkey?>][<?=$skey?>]"><?=$svalue?></textarea></td>
                <?php endforeach?>
              </tr>
            <?php endforeach?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="<?=count($language)?>"></td>
              <td align="center"><button class="translate-confirm" type="submit"><?=label('confirm')?></button></td>
            </tr>
          </tfoot>
        </table>
      </form>
    </div>
  </div>
</section>