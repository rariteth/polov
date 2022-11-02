<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BSitemapMenuController extends BController
{
  public $position = 70;

  public $name = 'Карта сайта по ссылкам';
  
  public $moduleMenu = 'BSitemapMenu';
  
  public $modelClass = 'BSitemapMenu';
}