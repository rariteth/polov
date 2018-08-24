<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import;

use argilla\import\component\IFilter;

class HeaderFilter implements IFilter
{
  private $counter = 0;

  /**
   * Пропускаем данные заголовка
   * @param $item
   *
   * @return null
   */
  public function filterItem($item)
  {
    if( !$this->counter++ )
      return null;

    return $item;
  }
}