<?php
/**
 * @var BAllRegionController $this
 * @var BAllRegion $model
 * @var BActiveDataProvider $dataProvider
 */
?>
<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', [
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => [
    ['name' => 'id', 'class' => 'BPkColumn'],
    ['name' => 'countryName', 'filter' => $model->getCountryList()],
    ['name' => 'federalDistrictName', 'filter' => $model->getFederalDistrictList()],
    ['name' => 'regionName', 'filter' => $model->getRegionList()],
    ['name' => 'cityName'],
    ['class' => 'JToggleColumn', 'name' => 'enabled'],
    ['class' => 'BButtonColumn'],
  ],
]);