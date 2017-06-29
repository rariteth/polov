<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BCacheUrlController extends BController
{
  public $position = 10;

  public $name = 'Прогрев кэша';

  public $modelClass = 'BCacheUrl';
}