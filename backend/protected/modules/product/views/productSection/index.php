<?php
/**
 * @var BProductSectionController $this
 * @var BProductSection $model
 * @var BActiveDataProvider $dataProvider
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'sync_id', 'class' => 'OnFlyEditField', 'filter' => false, 'htmlOptions' => ['class' => 'span4']),
    array('name' => 'position', 'class' => 'OnFlyEditField', 'filter' => false),
    array('name' => 'name'),
    ['class' => 'BParentSelector'],
    [
      'name' => 'BProductGroup',
      'header' => 'Группы товаров',
      'class' => 'BPopupColumn',
      'parameters' => ['BProductGroup[type]' => 'product'],
      'iframeAction' => '/product/group/productGroup/index',
    ],
    [
      'name' => \argilla\modules\news\models\BNews::class,
      'header' => 'Инструкции',
      'class' => 'BPopupColumn',
      'parameters' => ['argilla_modules_news_models_BNews[section_id]' => '2'],
      'iframeAction' => '/news/news/index',
    ],
    array('class' => 'JToggleColumn', 'name' => 'visible'),
    array('class' => 'BButtonColumn'),
  ),
));