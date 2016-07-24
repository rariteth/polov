<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BEmptyProductAssociation extends BAssociation
{
  public function getChecked($parameters)
  {
    return  false;
  }
}