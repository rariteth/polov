<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UrlMenuModule extends BModule
{
  public $enabled = true;

  public $name = 'Меню по ссылкам';

  public $defaultController = 'BUrlMenu';
}