<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.news.controllers
 */
namespace argilla\modules\news\backend\controllers;

use argilla\modules\news\backend\models\BNewsSection;
use Yii, BController;
Yii::import('backend.controllers.BController');

class BNewsSectionController extends BController
{
  public $name = 'Разделы';

  public $modelClass = BNewsSection::class;

  public $position = 20;
}