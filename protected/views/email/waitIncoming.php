<?php
/**
 * @var array|null $fields
 * @var array|null $exceptedAttributes
 * @var WaitIncoming|null $model
 * @var array $_data_
 */
?>

<?php
$url = $model->product_url;
$name = $model->product_name;

if( !empty($url) )
  $fields['Ссылка'] = CHtml::link($name, $host.$url, ['target' => '_blank']);
else
  $fields['Название'] = $name;
?>

<?php $this->renderPartial('frontend.views.email.defaultBackend', CMap::mergeArray($_data_, ['fields' => $fields]))?>