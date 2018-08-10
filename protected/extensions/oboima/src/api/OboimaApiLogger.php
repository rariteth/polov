<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api;

use Yii, LogService;

Yii::import('share.components.LogService');

class OboimaApiLogger
{
  private $logger;

  /**
   * OboimaApiLogger constructor.
   * @throws \CException
   */
  public function __construct()
  {
    $logPath = Yii::app()->getRuntimePath().'/api/';
    if( !file_exists($logPath) )
      \CFileHelper::createDirectory($logPath, intval('777', 8));

    $this->logger = new LogService('api.log');
    $this->logger->setMaxLogFiles(10);
    $this->logger->setMaxFileSize(50000);
    $this->logger->showLog = false;
    $this->logger->setLogPath($logPath);
  }

  public function logInput()
  {
    $message = [
      'Request',
      'url: '.Yii::app()->request->requestUri,
      'ip: '.Yii::app()->request->userHostAddress,
      'rawBody: '.Yii::app()->request->getRawBody(),
      "\n"
    ];

    $this->logger->log(implode("\n", $message), true);
  }

  public function logOutput($output)
  {
    $message = [
      'Response',
      'rawBody: '.$output,
      "\n"
    ];

    $this->logger->log(implode("\n", $message), true);
  }
}