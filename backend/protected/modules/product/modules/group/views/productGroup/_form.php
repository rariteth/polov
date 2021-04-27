<?php
/**
 * @var BProductGroupController $this
 * @var BProductGroup $model
 */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php
/* @var $form BActiveForm */
$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
?>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

<table class="detail-view table table-striped table-bordered">
  <tbody>

    <?php echo $form->textFieldRow($model, 'position', array('class' => 'span1')); ?>

    <?php echo $form->dropDownListDefaultRow($model, 'section_id', BProductSection::listData()); ?>

    <?php echo $form->textFieldRow($model, 'name'); ?>

    <?php echo $form->textFieldRow($model, 'alt_name'); ?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', [
        'model' => $model,
        'destination' => 'BProduct',
        'header' => 'Фильтры товаров группы'
    ])?>

    <?php $this->widget('backend.modules.filter.components.BFilterGridWidget', [
        'model' => $model,
        'destination' => 'BProductReverse',
        'header' => 'Фильтры товаров к каким привязыть'

    ])?>

    <?php /*if( !$model->isNewRecord ) { ?>
    <tr class="">
      <th class=""><label>Продукты</label></th>
      <td>
        <?php $this->widget('BGridView', array(
          'id' => 'BAssociations',
          'template' => "{items}\n{scripts}\n{pager}",
          'dataProvider' => new CArrayDataProvider($model->getAssociations()),
          'columns' => array(
            array('name' => '#', 'value' => '$data->dst_id'),
            array('name' => 'position', 'class' => 'OnFlyEditField', 'header' => 'Позиция', 'ajaxUrl' => Yii::app()->controller->createUrl("association/onflyedit")),
            array('name' => 'articul', 'value' => '$data->product->articul', 'header' => 'Артикул'),
            array('name' => 'name', 'value' => '$data->product->name', 'header' => 'Заголовок'),
            array('name' => 'sync_id', 'value' => '$data->product->sync_id', 'header' => '1с id'),
          ),
        )); ?>
      </td>
    </tr>
    <?php } */?>

  </tbody>
</table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>