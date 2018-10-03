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
          'value' => 'index',
          'class' => 'btn-flat',
        ],
        'url' => $this->createUrl('reindex'),
      ]);
    ?>

    <?php $this->widget(BButton::class, array(
      'label' => 'Добавить',
      'url' => $this->createUrl('create', [get_class($model) => Yii::app()->request->getQuery(get_class($model), array())]),
      'type' => 'primary',
      'popupDepended' => true,
    )); ?>
  </div>

  <?php /*
  $this->widget(\argilla\core\process\widget\ProcessWidget::class, [
    'processName' => 'ESIndexer'.Utils::toCamelCase(\argilla\elasticSearch\ESHelper::getIndexPrefix()).'Facet',
    'dependedBlockCssClass' => 'button-block',
    //'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
  ]); */
  ?>

  <?php
  $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
    'processName' => 'ESIndexer'.Utils::toCamelCase(\argilla\elasticSearch\ESHelper::getIndexPrefix()).'Facet',
    'dependedBlockCssClass' => 'button-block',
    'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
  ]);
  ?>

  <!--вставить прогрессбар в <div class='box-body'>-->
  <!--<div class="progress sm">
    <div class="progress-bar progress-bar-primary progress-bar-striped" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
      <span class="sr-only">40% Complete (success)</span>
    </div>
  </div>-->

</div>