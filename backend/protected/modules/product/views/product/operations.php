<?php
/**
 * @var BProductController $this
 * @var BProduct $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('backend.modules.product.widgets.BGroupOperationsGrid', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'buttonsTemplate' => 'buttons/_operations'
));