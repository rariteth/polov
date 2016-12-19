<?php
/**
 * @var BController $this
 * @var BActiveRecord $model
 */
?>
<div class="s-buttons s-buttons-top">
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