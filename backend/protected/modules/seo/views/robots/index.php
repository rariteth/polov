<?php
/**
 * @var BRobots $model
 * @var boolean $isAllowedEdit
 * @var BActiveForm $form
 */
?>
<?php Yii::app()->breadcrumbs->show();?>

<?php if( !$isAllowedEdit ) {?>
  <div class="alert alert-block">
    <button type="button" class="close" data-dismiss="alert">&times;</button>
    <h4>Внимание!</h4>
    Редактирование файла robots.txt из backend запрещено! Для разрешения редактирования файла robots.txt, нужно добавить соответствующее првило в файл .gitignore
  </div>
 <?php }?>

<?php $form = $this->beginWidget('BActiveForm', array('id' => 'robots')); ?>

  <?php if( $isAllowedEdit ) {?>
    <div class="s-buttons s-buttons-additional">
      <?php $this->widget('BButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Сохранить',
        'htmlOptions' => array('name' => 'action', 'value' => 'index'),
        'popupDepended' => true,
      )); ?>
    </div>
  <?php }?>

  <div class="m10">
    <?php echo $form->textArea($model, 'data', ['rows' => 40, 'style' => 'width: 99%']);?>
  </div>

  <?php if( $isAllowedEdit ) {?>
    <div class="s-buttons s-buttons-additional">
      <?php $this->widget('BButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Сохранить',
        'htmlOptions' => array('name' => 'action', 'value' => 'index'),
        'popupDepended' => true,
      )); ?>
    </div>
  <?php }?>
<?php $this->endWidget(); ?>