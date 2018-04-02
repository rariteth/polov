<div class="text-right">

  <?php $this->widget('BButton', array(
    'buttonType' => 'link',
    'type' => 'clear',
    'label' => 'Очистить',
    'url' => $this->createUrl('create'),
    'htmlOptions' => array(
      'class' => 'btn-primary btn-flat',
    ),
  )); ?>

  <?php if ($model->id) { ?>
    <?php $this->widget('BButton', array(
      'buttonType' => 'link',
      'type' => 'primary',
      'label' => 'Добавить',
      'url' => $this->createUrl('create', array('parent' => $model->id)),
      'htmlOptions' => array(
        'class' => 'btn-flat',
      ),
    )); ?>
  <?php } ?>

  <?php $this->widget('BButton', array(
    'buttonType' => 'submit',
    'type' => 'primary',
    'label' => $model->isNewRecord ? 'Создать' : 'Применить',
    'htmlOptions' => array(
      'class' => 'btn-flat',
    ),
  ));?>

</div>