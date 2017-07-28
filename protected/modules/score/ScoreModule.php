<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ScoreModule extends CWebModule
{
  public function init()
  {
    Yii::import('score.models.*');
    Yii::import('score.components.ScoreManager');
    $this->setViewPath(Yii::getPathOfAlias('frontend.views'));
  }
}