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
    $production = GlobalConfig::instance()->frontendConfigPath.'/production.php';

    if( !file_exists($production) )
      return;

    $config = require_once $production;
    if( !isset($config['components']['cache']) )
      return;

    /**
     * @var $cache CCache
     */
    if( $cache = Yii::createComponent($config['components']['cache']) )
    {
      $cache->init();
      $cache->flush();
    }
  }
}