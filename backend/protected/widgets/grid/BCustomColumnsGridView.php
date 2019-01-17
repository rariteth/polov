<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 *
 * Example:
 * <pre>
 * $this->widget('BCustomColumnsGridView', array(
 *   'dataProvider' => $model->search(),
 *   'filter' => $model,
 *   'columns' => array(
 *     array(
 *       'name' => 'BProduct',
 *       'header' => 'Продукты',
 *       'class' => 'BPopupColumn',
 *       'iframeAction' => 'index',
 *     ),
 *   ),
 * ));
 * </pre>
 */

Yii::import('backend.modules.settings.models.BGridSettings');

class BCustomColumnsGridView extends BGridView
{
  public $templateColumns = array();

  public $defaultIdColumnAttribute = [
    'name' => 'id',
    'class' => 'BPkColumn',
    'filter' => null,
    'associationClass' => 'BAssociation',
  ];

  public function init()
  {
    $this->filterTools = CMap::mergeArray($this->getSettingsToolButtons(), $this->filterTools);
    $this->templateColumns = $this->columns;
    $this->columns = $this->getGridColumns();
    array_push($this->columns, array('class' => 'BButtonColumn'));
    $this->configureIdColumn();
    $this->mergeTemplateColumns($this->templateColumns);

    parent::init();
  }

  /**
   * Настраиваем колонку id
   */
  protected function configureIdColumn()
  {
    $idColumnIndex = $this->findIndexIdColumn();

    if( is_null($idColumnIndex) && Yii::app()->controller->popup )
    {
      array_unshift($this->columns, $this->defaultIdColumnAttribute);
      $idColumnIndex = $this->findIndexIdColumn();
    }

    $this->columns[$idColumnIndex]['class'] = $this->defaultIdColumnAttribute['class'];
    $this->columns[$idColumnIndex]['associationClass'] = $this->defaultIdColumnAttribute['associationClass'];

    if( Yii::app()->controller->popup )
    {
      $this->columns[$idColumnIndex] = array_merge($this->columns[$idColumnIndex], Yii::app()->request->getParam('BPkColumn', []));
    }
  }

  protected function findIndexIdColumn()
  {
    foreach($this->columns as $index => $column)
    {
      if( isset($column['name']) && $column['name'] == 'id' )
      {
        return $index;
      }
    }

    return null;
  }

  /**
   * @return array
   */
  protected function getGridColumns()
  {
    $columns = array();

    foreach($this->getSettings() as $i => $settings)
    {
      if( !$this->isColumnValid($settings['name']) )
        continue;

      if( $settings->field_type == 'assignment' )
      {
        $columns[$i]['name'] = AssignmentHelper::fieldToType($settings['name']);
      }
      else
      {
        $columns[$i]['name'] = $settings['name'];
      }

      if( !empty($settings['header']) )
        $columns[$i]['header'] = $settings['header'];

      if( !empty($settings['class']) )
      {
        $columns[$i]['class'] = $settings['class'];

        if( $settings['class'] == 'BEditColumn' && Yii::app()->controller->popup )
          $columns[$i]['openInNewWindow'] = true;
      }

      if( !empty($settings['type']) )
        $columns[$i]['type'] = $settings['type'];

      $columns[$i]['filter'] = $settings->getFilter();

      $columns[$i]['hideColumn'] = !$settings->grid;
    }

    return $columns;
  }

  /**
   * @return BGridSettings[]
   */
  protected function getSettings()
  {
    $criteria = new CDbCriteria;
    $criteria->order = 'IF(position, position, 999999)';

    return BGridSettings::model()->visible()->findAll($criteria);
  }

  /**
   * Добавляем к столбцам те, которые описаны в шаблоне
   * и о которых существует запись в таблице с настройками
   *
   * @param array $templateColumns
   */
  protected function mergeTemplateColumns($templateColumns)
  {
    foreach($templateColumns as $templateColumn)
    {
      foreach($this->columns as $i => $column)
      {
        if( Arr::get($column, 'name') !== $templateColumn['name'] )
          continue;

        if( isset($column['header']) )
          $templateColumn['header'] = $column['header'];

        $this->columns[$i] = $templateColumn;
      }
    }
  }

  /**
   * @param $name
   *
   * @return bool
   */
  protected function isColumnValid($name)
  {
    try
    {
      foreach($this->templateColumns as $column)
        if( $column['name'] == $name )
          return true;

      $value = $this->filter->{$name};
      return true;
    }
    catch(CException $e)
    {
      return false;
    }
  }

  protected function getSettingsToolButtons()
  {
    $edit = $this->widget('BButton', [
      'htmlOptions' => ['class' => 'btn btn-box-tool', 'target' => '_blank'],
      'label' => '<i class="fa fa-gear"></i>',
      'url' => $this->owner->createUrl("/settings/gridSettings/index/"),
      'popupDepended' => true,
      'encodeLabel' => false,
    ], true);

    $view = $this->widget('BAssignerButton', [
      'label' => '<i class="fa fa-eye"></i>',
      'encodeLabel' => false,
      'assignerOptions' => array(
        'iframeUrl' => $this->owner->createUrl("/settings/gridSettings/index/", ['popup' => true]),
        'updateGridId' => $this->id
      ),
      'htmlOptions' => ['class' => 'btn btn-box-tool'],
      'popupDepended' => true,
    ], true);

    return [$view, $edit];
  }
}