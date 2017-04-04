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

  public $value = '$data->parent ? $data->parent->name : null';

  public $filter = [];

  public function init()
  {
    parent::init();

    if( $model = Arr::reset( $this->grid->dataProvider->getData()) )
      $this->filter = $model->getParentListData();
  }
}