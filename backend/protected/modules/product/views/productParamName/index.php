<?php
/**
 * @var BProductParamNameController $this
 * @var BProductParamName $model
 * @var ParameterManager $parameterManager
 * @var CDataProvider $dataProvider
 * @var BDataColumn $structureColumn
 */
?>

<?php Yii::app()->breadcrumbs->show();

$this->widget('BGridView', array(
  'filter' => $model,
  'dataProvider' => $dataProvider,
  'buttonsTemplate' => '_form_button_create',
  'rowCssClassExpression' => '$data->isGroup() ? "group" : ($row % 2 ? "odd" : "even" )',
  'columns' => array(
    array('name' => 'id', 'class' => 'BPkColumn'),
    array('name' => 'position', 'htmlOptions' => array('class' => 'span1'), 'class' => 'OnFlyEditField', 'header' => 'Позиция', 'filter' => false),
    //array('name' => 'selection_position', 'htmlOptions' => array('class' => 'span1'), 'class' => 'OnFlyEditField', 'header' => 'Поз. фильтра', 'filter' => false),
    array('name' => 'name', 'header' => 'Название', 'filter' => false),
    $structureColumn,
    [
      'name' => 'paramAlias',
      'header' => 'Алиас фильтра',
      'htmlOptions' => ['class' => 'span2'],
      'class' => 'BConditionDataColumn',
      'filter' => false,
      'columns' => [['class' => 'BDataColumn'], ['class' => 'OnFlyEditField']],
      'condition' => '$data["selection"]'
    ],
    array('name' => 'sync_id', 'class' => 'OnFlyEditField', 'htmlOptions' => array('class' => 'span5'), 'header' => 'Guid', 'filter' => false),
    array('name' => 'type', 'header' => 'Тип', 'filter' => false, 'value' => '$data->isGroup() ? "" : $data->types[$data->type]'),
    array('name' => 'key', 'htmlOptions' => array('class' => 'span3'), 'class' => 'OnFlyEditField', 'header' => 'Ключ', 'filter' => false),
    array('class' => 'ParamToggleColumn', 'name' => 'visible', 'header' => 'Вид', 'filter' => false),
    array('class' => 'ParamToggleColumn', 'name' => 'product', 'header' => '<span data-original-title="Параметр отображается в карточке товара" data-placement="bottom">Карточка</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip')),
    array('class' => 'ParamToggleColumn', 'name' => 'section', 'header' => '<span data-original-title="Параметр отображается на разводной в режиме \'Плитка\'" data-placement="bottom">Плитка</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip')),
    array('class' => 'ParamToggleColumn', 'name' => 'section_list', 'header' => '<span data-original-title="Параметр отображается на разводной в режиме \'Список\'" data-placement="bottom">Список</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip')),
    //array('class' => 'ParamToggleColumn', 'name' => 'selection', 'header' => '<span data-original-title="Параметр участвует в подборе">Подбор</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip')),
    array('class' => 'ParamToggleColumn', 'name' => 'system', 'header' => '<span data-original-title="Выбирается везде, но по умолчанию не выводится" data-placement="bottom">Системный</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip')),
    array('class' => 'ParamToggleColumn', 'name' => 'use_in_offer', 'header' => '<span data-original-title="Использовать в торговых предложениях" data-placement="bottom">Использовать ТП</span>', 'filter' => false, 'headerHtmlOptions' => array('rel' => 'tooltip'), 'hideColumn' => !Yii::app()->getModule('product')->getModule('offer')->enabled),

    array('class' => 'ParamButtons'),
  ),
));
?>

<script>
  //<![CDATA[
  document.addEventListener('DOMContentLoaded', function() {
    $(function() {
      var headerTooltips = function() {
        jQuery('th[rel="tooltip"] > span').tooltip().css('border-bottom', '1px dashed');
      };
      jQuery.fn.yiiGridView.addObserver('yw0', headerTooltips);
      headerTooltips();
    });
  });
  //]]>
</script>
