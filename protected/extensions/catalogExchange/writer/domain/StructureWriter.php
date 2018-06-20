<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\writer\action\IWriteAction;
use argilla\ext\catalogExchange\writer\IWriter;
use argilla\ext\catalogExchange\repository\StructureRepository;

class StructureWriter implements IWriter
{
  const DATA_TYPE = 'structure';

  private $structureRepository;

  public function __construct()
  {
    $this->structureRepository = new StructureRepository();
  }

  public function update(IWriteAction $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IWriteAction $action)
  {
    $this->structureRepository->insertPart($action->getItems());
  }

  public function delete(IWriteAction $action)
  {
    // TODO: Implement delete() method.
  }

}