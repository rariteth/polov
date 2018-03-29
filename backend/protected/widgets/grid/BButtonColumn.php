<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.widgets.grid
 */
Yii::import('bootstrap.widgets.TbButtonColumn');

class BButtonColumn extends TbButtonColumn
{
  public $template = '{update} {delete}';

  public $buttons = array(
    'update' => array(
      'options' => array('class' => 'update btn btn-primary btn-flat btn-xs fa fa-pencil'),
    ),
    'delete' => array(
      'options' => array('class' => 'delete btn btn-primary btn-flat btn-xs fa fa-remove'),
    ),
  );

  public $header = 'Действия';

  public function renderFilterCell()
  {
    return;
  }

  public function isFilterEmpty()
  {
    return true;
  }
}
