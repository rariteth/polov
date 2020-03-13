<?php

namespace argilla\core\debug\requestTracer;

use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use Yii;

class RequestTracer
{
  /** @var Logger */
  private $logger;

  private $lastMessage;

  public function __construct($logFileName)
  {
    $this->logger = new Logger($logFileName);
  }

  public function getLogger(): ILogger
  {
    return $this->logger;
  }

  public function trace($filterDuplicateData = true)
  {
    $message = "[begin trace]==============================================================";
    $message .= "\nuri:".Yii::app()->request->getRequestUri();
    $message .= "\nheader:".print_r($this->getAllHeaders(), true);
    $message .= "\nbody:".Yii::app()->request->getRawBody();
    $message .= "\n[end trace]======================================================================================================";

    if( $filterDuplicateData )
    {
      if( $this->filterDuplicateMessage($message) )
        $this->logger->log($message);
    }
    else
    {
      $this->logger->log($message);
    }

    $this->logger->flush();
  }

  private function filterDuplicateMessage($message): bool
  {
    if( $message == $this->lastMessage )
      return false;

    $this->lastMessage = $message;

    return true;
  }

  private function getAllHeaders()
  {
    $headers = [];
    foreach($_SERVER as $name => $value)
    {
      if( substr($name, 0, 5) == 'HTTP_' )
      {
        $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
      }
    }

    return $headers;
  }
}