<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class BSimilarController extends BController
{
  public $name = 'Похожие';

  public $enabled = true;

  public $modelClass = 'BSimilar';

  public $position = 300;
}