<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class SetOrderIndexCommand extends CConsoleCommand
{
  public function actionIndex($index)
  {
    Yii::app()->db->schema->commandBuilder->createSqlCommand("ALTER TABLE `{{order}}` AUTO_INCREMENT = ".intval($index))->execute();
  }
}