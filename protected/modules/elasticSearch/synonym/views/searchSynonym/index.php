<?php
/**
 * Created by ostashev (05.09.18 18:52)
 * @var BSearchSynonymController $this
 * @var BSearchSynonym $model
 * @var BActiveForm $form
 */


Yii::app()->breadcrumbs->show();

?>

<?php $form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId())); ?>
  <div class="s-buttons s-buttons-additional">
    <?php $this->widget('BButton', array(
      'buttonType' => 'submit',
      'type' => 'primary',
      'label' => 'Сохранить',
      'htmlOptions' => array('name' => 'action', 'value' => 'index'),
      'popupDepended' => true,
    )); ?>
  </div>
<?php echo $form->errorSummary($model); ?>
<?php echo $form->renderRequire(); ?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>

    <?php echo $form->textAreaRow($model, 'data', ['rows' => 30]); ?>

    </tbody>
  </table>

  <div class="s-buttons s-buttons-additional">
    <?php $this->widget('BButton', array(
      'buttonType' => 'submit',
      'type' => 'primary',
      'label' => 'Сохранить',
      'htmlOptions' => array('name' => 'action', 'value' => 'index'),
      'popupDepended' => true,
    )); ?>
  </div>
<?php $this->endWidget(); ?>