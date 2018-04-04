<?php
/**
 * @var BInfo $model
 * @var BInfoController $this
 * @var integer $current
 */
?>

<div class="row">

  <div class="col-md-3">
    <div class="box box-solid">
      <div class="box-header with-border">
        <h3 class="box-title">Структура</h3>

        <div class="box-tools">
          <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
          </button>
        </div>
      </div>

      <div class="box-body">
        <?php $this->renderPartial('_tree', $_data_)?>
        <?php $this->widget('TreeviewActionsWidget', array('model' => $model));?>
      </div>

    </div>
  </div>

  <div class="col-md-9">
    <?php echo $this->renderPartial('_form', array('model' => $model, 'path' => $path)); ?>
  </div>

</div>