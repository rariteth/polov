<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer;

use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\action\WriterAction;

class WriterManager implements IWriterManager
{
  /**
   * @var IWriter[]
   */
  private $writers;

  /**
   * @var \LogService
   */
  private $logger;

  public function __construct()
  {
    $this->writers = [];

    \Yii::import('frontend.share.components.LogService');
    $this->logger = new \LogService('writer.log');
  }

  /**
   * @param IWriteAction[] $actions
   */
  public function executeWriterActions(array $actions)
  {
    foreach($actions as $action)
    {
      try
      {
        $this->execute($action);
      }
      catch(\Exception $exception)
      {
        $this->logger->error($exception->getMessage());
      }
    }
  }

  protected function execute(IWriteAction $action)
  {
    if( !($writer = $this->getWriter($action->getWriterClass())) )
      return;

    if( $action->getActionType() == WriterAction::TYPE_UPDATE )
    {
      $writer->update($action);
    }
    else if( $action->getActionType() == WriterAction::TYPE_INSERT )
    {
      $writer->insert($action);
    }
    else if( $action->getActionType() == WriterAction::TYPE_DELETE )
    {
      $writer->delete($action);
    }
  }

  /**
   * @param $writerClass
   *
   * @return IWriter|null
   */
  private function getWriter($writerClass)
  {
    if( !isset($this->writers[$writerClass]) )
    {
      try
      {
        $writer = new $writerClass;
        $this->writers[$writerClass] = $writer;
      }
      catch(\Exception $exception)
      {

      }
    }

    return $this->writers[$writerClass];
  }
}