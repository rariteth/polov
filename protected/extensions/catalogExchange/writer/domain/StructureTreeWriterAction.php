<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\repository\StructureTreeRepository;
use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;

class StructureTreeWriterAction implements IWriterAction
{
  private $structureTreeRepository;

  public function __construct()
  {
    $this->structureTreeRepository = new StructureTreeRepository();
  }

  public function update(IActionScope $action)
  {
    // TODO: Implement update() method.
  }

  public function insert(IActionScope $action)
  {
    $this->structureTreeRepository->insertPart($action->getItems());
  }

  public function delete(IActionScope $action)
  {
    // TODO: Implement delete() method.
  }
}