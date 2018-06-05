<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\onTime\commands;

use argilla\ext\onTime\api\OnTimeApi;
use argilla\ext\onTime\OnTimeConfig;
use Yii, LoggingCommand, Exception, Utils;

Yii::import('frontend.commands.components.LoggingCommand');
class OnTimeCommand extends LoggingCommand
{
  public function actionRefresh()
  {
    Utils::longLife(10);

    $config = OnTimeConfig::loadFromFile();
    $api = new OnTimeApi($config);
    try
    {
      $this->logger->log('Обновление городов');
      $api->refreshCityList();
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    try
    {
      $this->logger->log('Обновление пунктов самовывоза');
      $api->refreshPickPointList();
    }
    catch(Exception $e)
    {
      $this->logger->error($e->getMessage());
    }

    $this->logger->log('Работа завершена');
  }
}