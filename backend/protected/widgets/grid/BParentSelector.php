<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример:
 * 'columns' => [
 *   ['name' => 'id', 'class' => 'BPkColumn'],
 *   ['name' => 'name'],
 *   ['class' => 'BParentSelector'],
 * ]
 */
/**
 * Class BParentSelector
 */
class BParentSelector extends BDataColumn
{
  public $name = 'parentId';

  public $filter = [];

  public function init()
  {
    parent::init();

    if( $this->grid->dataProvider->model->asa('tree') )
    {
      $this->filter = $this->grid->dataProvider->model->getParentListData();
      $this->value = '$data->parent ? $data->parent->name : null';
    }
    else
    {
      $this->filter = false;
      $this->value = '';
      $this->hideColumn = true;
    }
  }
}