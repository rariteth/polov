<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\StructureTreeRepository;
use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;

class StructureTreeWriter implements IWriter
{
  const DATA_TYPE = 'structureTree';

  private $structureTreeRepository;

  public function __construct()
  {
    $this->structureTreeRepository = new StructureTreeRepository();
  }

  public function update(IWriteAction $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IWriteAction $action)
  {
    $this->structureTreeRepository->insertPart($action->getItems());
  }

  public function delete(IWriteAction $action)
  {
    // TODO: Implement delete() method.
  }

}