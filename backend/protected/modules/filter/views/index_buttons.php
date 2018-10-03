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
        'label' => 'Обновить фильтры',
        'htmlOptions' => [
          'name' => 'action',
          'value' => 'index',
          'class' => 'btn-flat',
        ],
        'url' => $this->createUrl('refreshAll'),
      ]);
    ?>
  </div>

    <?php
    $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
      'processName' => 'refreshBackendFilterList',
      'dependedBlockCssClass' => 'button-block',
      'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
    ]);
    ?>
</div>