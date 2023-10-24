<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.modules.filter.models.FilterModel');
/**
 * Class BFilterGridWidget
 */
class BFilterFieldsGridWidget extends CWidget
{
  /**
   * @var BActiveRecord
   */
  public $model;

  /**
   * @var string
   */
  public $destination;

  public $header = 'Фильтры столбцов';

  public $trHtmlOptions = [];

  public $grid;

  public $reverse = false;

  private $filterList;

  public function init()
  {
    if( is_null($this->model) )
      throw new CHttpException(500, 'Укажите свойство model для виджета '.__CLASS__);

    if( is_null($this->destination) )
      throw new CHttpException(500, 'Укажите свойство destination для виджета '.__CLASS__);

    if( $this->isAvailable() )
    {
      $criteria = new CDbCriteria();
      $criteria->compare('source_id', $this->model->id);
      $criteria->compare('source', get_class($this->model));
      $criteria->compare('destination', $this->destination);

      $this->filterList = FilterModel::model()->findAll($criteria);
    }
  }

  public function run()
  {
    if( !$this->isAvailable() )
      return;

    echo CHtml::openTag('tr', $this->trHtmlOptions);
    echo '<th><label>'.$this->header.'</label></th><td>';
    $this->renderGrid();
    echo '</td>';
    echo CHtml::closeTag('tr');
  }

  private function renderGrid()
  {
    //$updateButtonClass = 'edit_offer_button';

    $offerColumns = [
      [
        'name' => 'description',
        'header' => 'Название',
        'class' => 'OnFlyEditField',
        'ajaxUrl' => Yii::app()->controller->createUrl('/filter/filter/onflyedit'),
      ],
      [
        'name' => 'exclude',
        'header' => 'Тип',
        'class' => 'OnFlyEditField',
        'dropDown' => ['Белый список', 'Исключения'],
        'ajaxUrl' => Yii::app()->controller->createUrl('/filter/filter/onflyedit'),
      ],
      [
        'class' => 'BButtonColumn',
        'template' => '{delete}',
        //'updateButtonUrl' => 'Yii::app()->controller->createUrl("/filter/filter/update", array("id" => $data->primaryKey, "popup" => true))',
        //'updateButtonOptions' => array('class' => 'update '),
        'deleteButtonUrl' => 'Yii::app()->controller->createUrl("/filter/filter/delete", array("id" => $data->primaryKey))'
      ],
    ];

    $state = Yii::app()->controller->popup;
    Yii::app()->controller->popup = false;
    $this->grid = $this->controller->widget('BGridView', [
      'dataProvider' => new CArrayDataProvider($this->filterList, ['pagination' => false]),
      'template' => "<div class='navbar'>{buttons}</div>\n{items}\n{pager}\n{scripts}",
      'filter' => $this->model,
      'buttonsTemplate' => 'backend.modules.filter.views.create_filter_button2',
      'columns' => $offerColumns,
      'skin' => ['destination' => $this->destination]
    ]);
    Yii::app()->controller->popup = $state;
    //$this->registerUpdateScript($grid->id, $updateButtonClass);
  }

  /*  private function registerUpdateScript($widgetId, $updateButtonClass)
    {
      Yii::app()->clientScript->registerScript($updateButtonClass.'_script', "
        jQuery(document).on('click', '.{$updateButtonClass}', function(e){
          e.preventDefault();
          assigner.open(this.href, {'updateGridId' : '{$widgetId}'});
        });
      ");
  }*/

  private function isAvailable()
  {
    return !$this->model->isNewRecord;
  }
}