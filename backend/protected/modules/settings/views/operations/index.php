<?php
/**
 * @var $this BController
 */
Yii::import('backend.widgets.operations.CacheClearWidget');
?>
<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header">
        <i class="fa fa-edit"></i>
        <h3 class="box-title">Кэш</h3>
      </div>
      <div class="box-body pad table-responsive">

        <table class="table table-bordered text-center">
          <tbody>
          <tr>
            <td>
              <?php $this->widget(CacheClearWidget::class)?>
            </td>
            <?php /*
            <td>
              <button type="button" class="btn btn-block btn-default">Очисить assets</button>
            </td>
            <td>
              <button type="button" class="btn btn-block btn-default">Очисить логи</button>
            </td>
            <td>
              <button type="button" class="btn btn-block btn-default">Очисить все</button>
            </td>
            */?>
          </tr>
          </tbody>
        </table>
      </div>
      <!-- /.box -->
    </div>
  </div>
  <!-- /.col -->
</div>