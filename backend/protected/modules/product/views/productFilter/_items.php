<?php
/* @var BProductFilterController $this */
/* @var BFacetParameter $model */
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

    <?php echo $form->textRow($model, 'parameter', ['class' => 'span2']); ?>
    <?php echo $form->textRow($model, 'name', ['class' => 'span2']); ?>

    <?php echo $this->widget('RelatedItemsWidget', [
      'model' => $model,
      'relation' => 'items',
      'className' => 'BFacetVariant',
      'attributes' => [
        'variant' => ['class' => 'span1'],
        'position' => ['class' => 'span1'],
        'alias' => ['class' => 'span1'],
      ]
    ], true);?>

    </tbody>
  </table>

<?php $this->renderPartial('//_form_buttons', array('model' => $model));?>
<?php $this->endWidget(); ?>