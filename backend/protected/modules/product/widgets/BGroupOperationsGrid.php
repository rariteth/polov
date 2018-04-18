<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BGroupOperationsGrid extends BCustomColumnsGridView
{
  public $template = "<div class='box box-default filters {is-collapsed}'>{filters}</div>
                      <div class='box box-default'>
                        <div class='box-body'>
                          <div class='row margin-bottom'>
                            <div class='col-sm-2'>{selectWidget}</div>
                            <div class='col-sm-3'>{summary}</div>
                            <div class='col-sm-7'>{buttons}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'><div class='table-responsive'>{items}</div></div></div>
                          <div class='row'>
                            <div class='col-sm-1'>{pagesize}</div>
                            <div class='col-sm-11'>{pager}</div>
                          </div>
                          <div class='row'><div class='col-sm-12'>{buttons}</div></div>
                        </div>
                      </div>{scripts}";

  public $defaultIdColumnAttribute = [
    'name' => 'id',
    'class' => 'BPkColumn',
    'filter' => null,
    'associationClass' => 'BEmptyProductAssociation',
  ];

  public $hidePopupToggleColumns = false;

  public function renderSelectWidget()
  {
    $this->widget('backend.modules.product.widgets.GridSelect.GridSelectWidget', []);
  }

  protected function initColumns()
  {
    foreach($this->columns as $i => $column)
    {
      if( is_array($column) && !isset($column['class']) )
      {
        $this->columns[$i]['class'] = 'BDataColumn';
      }
      else if( Yii::app()->controller->popup )
      {
        if( in_array($column['class'], array('BButtonColumn', 'BPopupColumn')) )
        {
          unset($this->columns[$i]);
        }
        else if( in_array($column['class'], array('JToggleColumn', 'BToggleColumn')) )
        {
          $this->columns[$i]['class'] = 'BDataColumn';
          $this->columns[$i]['value'] = 'empty($data->'. $this->columns[$i]['name'].') ? "Нет" : "Да"';
        }
      }
    }

    parent::initColumns();
  }
}
