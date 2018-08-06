<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\product;

use argilla\import\component\IFilter;

class HeaderFilter implements IFilter
{
  public function filterItem($item)
  {
    if( $item[0] == 'Категория' || $item[0] == '﻿"Категория"' )
      return null;

    return $item;
  }
}