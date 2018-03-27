<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\ui;

use argilla\filter\components\Filter;

class FilterUi
{
  protected $form;

  public function __construct(Filter $filter)
  {
    $this->form = new FilterForm($filter);
  }

  /**
   * @return FilterForm
   */
  public function form()
  {
    return $this->form;
  }
}