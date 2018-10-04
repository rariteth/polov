<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 * @var BGridView $grid
 */
?>

<div>
  <div class="button-block pull-right">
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

  <?php
  $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
    'processName' => 'ESIndexer'.Utils::toCamelCase(\argilla\elasticSearch\ESHelper::getIndexPrefix()).'Facet',
    'dependedBlockCssClass' => 'button-block',
    'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
  ]);
  ?>
</div>

<?php
// не рендерим в данном шаблоне нижние кнопки и нижний прогрессбар
unset($grid->buttonsTemplate);
?>