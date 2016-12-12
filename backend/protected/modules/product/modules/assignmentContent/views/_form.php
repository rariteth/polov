<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @var BAssignmentContentController $this
 * @var BAssignmentContent $model
 * @var BActiveForm $form
 */

Yii::app()->breadcrumbs->show();

$form = $this->beginWidget('BActiveForm', array('id' => $model->getFormId()));
$this->renderPartial('//_form_buttons', array('model' => $model));
echo $form->errorSummary($model);
echo $form->renderRequire();

//Получаем рекурсивно состовное имя:  "родитель.название - элемент.название"
$recursiveName = function($item) use (&$recursiveName) {
  if(isset($item->parent)) {
    return $recursiveName($item->parent) . ' - ' . $item->name;
  }
  return $item->name;
};

//Получаем списки раздел, тип, коллекция.
//TODO: ПЕРЕПИСАТЬ! Тут полный треш, три списка генерируют 720 запросов.
$sections = BProductSection::model()->with('parent')->findAll();
$sectionList = CHtml::listData($sections, 'id', function($item) use ($recursiveName) {
  return $recursiveName($item);
});
uasort($sectionList, function($a, $b) {
  return strcmp($a, $b);
});

$types = BProductType::model()->with('parent')->findAll();
$typeList =  CHtml::listData($types, 'id', function($item) use ($recursiveName) {
  return $recursiveName($item);
});
uasort($typeList, function($a, $b) {
  return strcmp($a, $b);
});

$collections = BProductCollection::model()->with('parent')->findAll();
$collectionList = CHtml::listData($collections, 'id', function($item) use ($recursiveName) {
  return $recursiveName($item);
});
uasort($collectionList, function($a, $b) {
  return strcmp($a, $b);
});
?>

  <table class="detail-view table table-striped table-bordered">
    <tbody>
    <?php echo $form->dropDownListDefaultRow($model, 'section_id', $sectionList)?>

    <?php echo $form->dropDownListDefaultRow($model, 'type_id', $typeList)?>

    <?php echo $form->dropDownListDefaultRow($model, 'collection_id', $collectionList);?>

    <?php echo $form->dropDownListRow($model, 'location', AssignmentContentModule::$locations)?>

    <?php echo $form->ckeditorRow($model, 'content')?>

    <?php echo $form->checkBoxRow($model, 'visible');?>
    </tbody>
  </table>

<?php
$this->renderPartial('//_form_buttons', array('model' => $model));
$this->endWidget();