<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.behaviors.*');
Yii::import('backend.components.dumpStatus.*');

class DumpStatusUpdateCommand extends LoggingCommand
{
  public function actionIndex()
  {
    $timerId = 'DumpStatusManager';
    $this->logger->startTimer($timerId);
    $dumpStatusManager = new DumpStatusManager();
    $dumpStatusManager->update();
    $this->logger->log($this->logger->finishTimer($timerId), true, true);
  }
}