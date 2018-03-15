<?php
/**
 * @var FController $this
 */
$this->widget('zii.widgets.CBreadcrumbs', [
  'separator' => '',
  'links' => $this->breadcrumbs,
  'encodeLabel' => false,
  'htmlOptions' => ['class' => 'breadcrumbs'],
  'activeLinkTemplate' => '<li><a href="{url}">{label}</a></li>',
  'inactiveLinkTemplate' => '<li>{label}</li>',
  'tagName' => 'ul',
  'homeLink' => '<li><a href=" '. Yii::app()->homeUrl . '">Главная</a></li>',
]);