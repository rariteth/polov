<?php
/**
 * @var BRobots $model
 * @var boolean $isAllowedEdit
 * @var BActiveForm $form
 */
?>
<?php Yii::app()->breadcrumbs->show();?>

<?php if( !$isAllowedEdit ) {?>
  <div class="alert alert-danger alert-dismissible">
    <h4><i class="icon fa fa-ban"></i> Внимание!</h4>
    Редактирование файла robots.txt из backend запрещено! Для разрешения редактирования файла robots.txt, нужно добавить соответствующее првило в файл .gitignore
  </div>
<?php } ?>

<?php $form = $this->beginWidget('BActiveForm', array('id' => 'robots')); ?>

  <?php if( $isAllowedEdit ) {?>
    <div class="navbar text-right">
      <?php $this->widget('BButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Сохранить',
        'htmlOptions' => array('name' => 'action', 'value' => 'index', 'class' => 'btn-flat'),
        'popupDepended' => true,
      )); ?>
    </div>
  <?php }?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <tr>
      <th><label for="BRobots_data">Данные</label></th>
      <td><?php echo $form->textArea($model, 'data', ['class' => 'form-control', 'rows' => 20, 'style' => 'max-width: 100%']);?></td>
    </tr>
    </tbody>
  </table>

  <?php if( $isAllowedEdit ) {?>
    <div class="navbar text-right">
      <?php $this->widget('BButton', array(
        'buttonType' => 'submit',
        'type' => 'primary',
        'label' => 'Сохранить',
        'htmlOptions' => array('name' => 'action', 'value' => 'index', 'class' => 'btn-flat'),
        'popupDepended' => true,
      )); ?>
    </div>
  <?php }?>
<?php $this->endWidget(); ?>