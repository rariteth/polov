<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2019 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace backend\dashboard;

interface IDashboardWidget
{
  public function render();

  public function isVisible();
}