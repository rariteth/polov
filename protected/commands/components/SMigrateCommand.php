<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('system.cli.commands.MigrateCommand');

class SMigrateCommand extends MigrateCommand
{
  public function run($args)
  {
    $result = parent::run($args);

    $this->flushCache();

    return $result;
  }

  public function flushCache()
  {
    if( Yii::app()->hasComponent('cache'))
      Yii::app()->getCache()->flush();
    else
      @touch(dirname(dirname(__DIR__)) . '/config/.env' );
  }
}