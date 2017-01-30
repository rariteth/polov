<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>
<div class="s-buttons s-buttons-top">

  <div class="button-block">
    <?php
      $this->widget('BButton', [
        'type' => 'primary',
        'label' => 'Обновить все',
        'htmlOptions' => [
          'name' => 'action',
          'value' => 'index'
        ],
        'url' => $this->createUrl('refreshAll'),
      ]);
    ?>
  </div>

    <?php
    $this->widget('ProcessWidget', [
      'processName' => 'refreshBackendFilterList',
      'dependedBlockCssClass' => 'button-block',
      'htmlOptions' => ['style' => 'height: 20px; text-align: center;'],
    ]);
    ?>
</div>