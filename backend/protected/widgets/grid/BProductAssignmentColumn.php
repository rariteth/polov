<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 */
class BProductAssignmentColumn extends BDataColumn
{
  const EVENT_DROPDOWN_FILTER_FILLED = 'dropdown.assignment.filter.wasFilled';

  protected function renderDataCellContent($row, $data)
  {
    $value = CHtml::value($data, $this->name);

    if( $value instanceof BActiveRecord && isset($value->name) )
    {
      echo $value->name;
    }
    elseif( is_array($value) )
    {
      echo implode(', ', array_map(function ($item) {
        return Arr::get($item, 'name');
      }, $value));
    }
    else
    {
      echo $this->grid->nullDisplay;
    }
  }

  protected function renderFilterDivContent()
  {
    if( is_string($this->filter)  )
    {
      echo $this->filter;
    }
    else if( $this->filter !== false && $this->grid->filter !== null && $this->name !== null && strpos($this->name, '.') === false )
    {
      $relations = $this->grid->filter->relations();
      $relation = isset($relations[$this->name]) ? $relations[$this->name][1] : null;
      if( !$relation )
        return;

      if( $this->filter == BGridSettings::FILTER_AUTOCOMPLETE )
      {
        $field = $this->name.'_id';
        echo CHtml::activeLabel($this->grid->filter, $field, array('id' => false));
        $this->renderAutoCompleteInput($field);
        echo CHtml::activeTextField($this->grid->filter, $this->name.'_id', array('id' => false, 'style' => 'display: none'));
      }
      else
      {
        $list = $this->getDropDownListData($relation);
        echo CHtml::activeLabel($this->grid->filter, $this->name.'_id', array('id' => false));
        echo CHtml::activeDropDownList($this->grid->filter, $this->name.'_id', $list, array('id' => false, 'prompt' => '', 'class' => 'form-control col-xs-2 input-sm'));
      }
    }
  }

  protected function getDropDownListData($relation)
  {
    $dao = new DaoAssignment();
    $criteria = new CDbCriteria();
    $criteria->select = 'id, name';

    if( empty($criteria->order) && Arr::get($this->grid->filter->tableSchema->columns, 'name') )
      $criteria->order = $this->grid->filter->getTableAlias(false, false).'.name';

    $data = $dao->getStructureElementsByCriteria(AssignmentHelper::modelToTableName(Yii::app()->cutClassPrefix($relation)), $criteria);
    $list = new ArrayObject();
    array_map(function ($element) use (&$list) {
      $list[$element['id']] = $element['name'];
    }, $data);

    Yii::app()->eventManager->trigger(self::EVENT_DROPDOWN_FILTER_FILLED, $relation, $list);

    return $list;
  }

  protected function renderAutoCompleteInput($field)
  {
    $name = CHtml::resolveName($this->grid->filter, $field);
    $modelName = 'B'.AssignmentHelper::fieldToModel($this->name);
    $value = Arr::get(Yii::app()->request->getParam(substr($name, 0, strpos($name, '[')), []), $field);

    $autoCompleteId = 'autocomplete_'.$field;
    $widget = Yii::app()->controller->widget('zii.widgets.jui.CJuiAutoComplete', [
      'scriptFile' => null,
      'id' => $autoCompleteId,
      'name' => 'temp',
      'value' => $this->getSelectedValue($field, $value),
      'sourceUrl' => Yii::app()->controller->createUrl('autocomplete', [
        'model' => $modelName,
        'field' => 'name',
      ]),
      'htmlOptions' => [
        'encode' => false,
        'class' => 'form-control col-xs-2 input-sm',
      ],
      'options' => [
        'select' => "js: function( event, ui ) { $('[name=".$this->createNameSelector($name)."]').val(ui.item.id).change(); }",
      ]
    ]);

    // Навешиваем обоработчик autocomplete после обновления grid
    $options = CJavaScript::encode($widget->options);
    Yii::app()->clientScript->registerScript(
      'observers'.$this->id,
      "jQuery.fn.yiiGridView.addObserver('".$this->grid->id."', function(id) {jQuery('#{$autoCompleteId}').autocomplete({$options});})",
      CClientScript::POS_READY
    );


    // Обработка события очистки поля
    Yii::app()->clientScript->registerScript($autoCompleteId, "
    $('body').on('change', '#$autoCompleteId', function() {
      if( $(this).val() == '' )
      $('[name=".$this->createNameSelector($name)."]').val('').change();
      
      e.preventDefault();
      
    });
    ", CClientScript::POS_READY);
  }

  protected function getSelectedValue($field, $value)
  {
    if( empty($value) )
      return '';

    $dao = new DaoAssignment();
    $data = $dao->getStructureElement(AssignmentHelper::fieldToTableName($field), ['id' => $value]);

    if( isset($data['name']) )
      return $data['name'];

    return '';
  }

  protected function createNameSelector($name)
  {
    return strtr($name, ['[' => '\\\\[', ']' => '\\\\]']);
  }
}