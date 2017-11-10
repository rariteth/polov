<?php
/**
 * @var FController $this
 */
$this->widget('zii.widgets.CBreadcrumbs', [
  'separator' => '',
  'links' => $this->breadcrumbs,
  'encodeLabel' => false,
  'htmlOptions' => ['class' => 'breadcrumbs'],
  'activeLinkTemplate' => '<li itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="{url}" itemprop="url"><span itemprop="title">{label}</span></a></li>',
  'inactiveLinkTemplate' => '<li itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><span itemprop="title">{label}</span></li>',
  'tagName' => 'ul',
  'homeLink' => '<li itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href=" '. Yii::app()->homeUrl . '" itemprop="url"><span itemprop="title">Главная</span></a></li>',
]);