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
use argilla\ext\catalogExchange\writer\domain\AssignmentWriter;
use argilla\ext\catalogExchange\writer\domain\ProductWriter;
use argilla\ext\catalogExchange\writer\domain\StructureTreeWriter;
use argilla\ext\catalogExchange\writer\domain\StructureWriter;
use argilla\ext\catalogExchange\writer\domain\ProductDictionaryWriter;

class WriterManager implements IWriterManager
{
  /**
   * @var IWriter[]
   */
  private $writers;

  public function __construct()
  {
    $this->writers = [];
    $this->writers[ProductWriter::DATA_TYPE] = new ProductWriter();
    $this->writers[StructureWriter::DATA_TYPE] = new StructureWriter();
    $this->writers[StructureTreeWriter::DATA_TYPE] = new StructureTreeWriter();
    $this->writers[AssignmentWriter::DATA_TYPE] = new AssignmentWriter();
    $this->writers[ProductDictionaryWriter::DATA_TYPE] = new ProductDictionaryWriter();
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
    if( !isset($this->writers[$action->getDataType()]) )
      return;

    $writer = $this->writers[$action->getDataType()];

    if( $action->getActionType() == WriterAction::TYPE_UPDATE )
    {
      $writer->update($action);
    }
    else if( $action->getActionType() == WriterAction::TYPE_INSERT )
    {
      $writer->insert($action);
    }
  }
}