<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\ext\retailCrm\components\RetailCrmXml;

class RetailCrmCommand extends CConsoleCommand
{
  public function actionRefreshIcml($serverName = 'kupimvamvino.ru')
  {
    $_SERVER['SERVER_NAME'] = $serverName;

    $retailCrmXml = new RetailCrmXml();
    $retailCrmXml->getBuilder()->alwaysForce = true;
    $retailCrmXml->buildXml();
  }
}