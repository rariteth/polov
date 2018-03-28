<?php
/**
 * @var $this BController
 * @var $model BBanner
 * @var $dataProvider BActiveDataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();?>

<?php $bannerGroups = array_merge(['' => 'Не заданно'], BannerModule::$bannerGroups)?>
<?php $this->widget('BGridView', array(
  'dataProvider' => $dataProvider,
  'filter' => $model,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'htmlOptions' => array('class' => 'span1'), 'header' => 'Позиция'),
    array('name' => 'title', 'header' => 'Название'),
    array('name' => 'period', 'filter' => false),
    array('name' => 'location', 'class' => 'OnFlyEditField', 'dropDown' => BannerModule::$bannerLocations, 'filter' => BannerModule::$bannerLocations),
    array('name' => 'group', 'class' => 'OnFlyEditField', 'dropDown' => $bannerGroups, 'filter' => $bannerGroups),
    array('name' => 'pagelist', 'header' => 'Страницы'),
    array('name' => 'img', 'class' => 'BImageColumn', 'filter' => false),
    array('name' => 'img_mobile', 'class' => 'BImageColumn', 'filter' => false),
    array('header' => 'Периодов', 'value' => 'count($data->periods)'),

    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
)); ?>