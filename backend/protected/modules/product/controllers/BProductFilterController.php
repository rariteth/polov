<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BProductFilterController extends BController
{
  public $position = 500;

  public $name = 'Фильтр продуктов';

  public $modelClass = 'BFacetParameter';
}