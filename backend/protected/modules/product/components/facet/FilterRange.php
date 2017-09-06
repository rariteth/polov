<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class FilterRange extends CModel
{
  public $primaryKey;

  public $from;

  public $to;

  public function attributeNames()
  {
    return [];
  }
}