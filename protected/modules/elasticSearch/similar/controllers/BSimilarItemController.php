<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\controllers;
use argilla\elasticSearch\similar\models\BSimilarItem;
use BController;

class BSimilarItemController extends BController
{
  public $showInMenu = false;

  public $name = 'Критерии похожести';

  public $enabled = true;

  public $modelClass = BSimilarItem::class;
}