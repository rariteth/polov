<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>
<div class="pull-right">

  <div class="button-block">
    <?php
      $this->widget('BButton', [
        'type' => 'primary',
        'label' => 'Переиндексировать фильтр',
        'htmlOptions' => [
          'name' => 'action',
          'value' => 'index'
        ],
        'url' => $this->createUrl('reindex'),
      ]);
    ?>

    <?php $this->widget('BButton', array(
      'label' => 'Добавить',
      'url' => $this->createUrl('create', [get_class($model) => Yii::app()->request->getQuery(get_class($model), array())]),
      'type' => 'info',
      'popupDepended' => true,
    )); ?>
  </div>

  <?php
  $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
    'processName' => 'ESIndexer'.ucfirst(\argilla\elasticSearch\ESHelper::getIndexPrefix()).'Similar',
    'dependedBlockCssClass' => 'button-block',
    'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
  ]);
  ?>
</div>