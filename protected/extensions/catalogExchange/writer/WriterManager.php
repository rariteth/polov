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

  public function __construct()
  {
    $this->writers = [];
    $this->writers['product'] = new ProductWriter();
  }

  /**
   * @param IWriteAction[] $actions
   */
  public function executeWriterActions(array $actions)
  {
    foreach($actions as $action)
    {
      $this->execute($action);
    }
  }

  protected function execute(IWriteAction $action)
  {
    $writer = $this->writers['product'];

    if( $action->getType() == WriterAction::TYPE_UPDATE )
    {
      $writer->update($action);
    }
    else if( $action->getType() == WriterAction::TYPE_INSERT )
    {
      $writer->insert($action);
    }
  }
}