<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace oboima\api;

use argilla\core\logger\Logger;
use Yii;

class OboimaApiLogger
{
  /**
   * @var Logger
   */
  private $logger;

  /**
   * OboimaApiLogger constructor.
   * @throws \CException
   */
  public function __construct()
  {
    $this->logger = new Logger('api.log', 10, 5);
    $this->logger->setDir('api');
  }

  public function logInput()
  {
    $message = [
      'Request',
      'url: '.Yii::app()->request->requestUri,
      'ip: '.Yii::app()->request->userHostAddress,
      'rawBody: '.Yii::app()->request->getPost('xml', ''),
      "\n"
    ];

    $this->logger->log(implode("\n", $message));
    $this->logger->flush();
  }

  public function logOutput($output)
  {
    $message = [
      'Response',
      'rawBody: '.$output,
      "\n"
    ];

    $this->logger->log(implode("\n", $message));
    $this->logger->flush();
  }
}