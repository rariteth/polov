<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.seo.controllers
 */
class BCanonicalController extends BController
{
  public $position = 70;

  public $name = 'Исключения';

  public $modelClass = 'BCanonical';

  public $moduleMenu = 'BCanonical';
}