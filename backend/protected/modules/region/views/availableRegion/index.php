<?php
/**
 * @var TreeRegionController $this
 * @var TreeData $model
 * @var BActiveDataProvider $dataProvider
 */
?>
<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'buttonsTemplate' => '',
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'countryName', 'filter' => BCountry::listData('name', 'name')),
    array('name' => 'federalDistrictName', 'filter' => BFederalDistrict::listData('name', 'name')),
    array('name' => 'regionName', 'filter' => BRegion::listData('name', 'name')),
    array('name' => 'cityName'),

    array('class' => 'JToggleColumn', 'name' => 'show_default'),
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));