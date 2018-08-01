<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CacheCommand extends CConsoleCommand
{
  public function actionClear()
  {
    Yii::app()->cache->flush();
  }
}