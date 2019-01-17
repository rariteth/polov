<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.widgets.grid.BDataColumn');

class BDateColumn extends BDataColumn
{
  public $filter = false;

  public $type = 'dateTime';
}