<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\writer\domain;

use argilla\ext\catalogExchange\writer\actionScope\IActionScope;
use argilla\ext\catalogExchange\writer\IWriterAction;
use argilla\ext\catalogExchange\repository\StructureRepository;

class StructureWriterAction implements IWriterAction
{
  private $structureRepository;

  public function __construct()
  {
    $this->structureRepository = new StructureRepository();
  }

  public function update(IActionScope $action)
  {
    $this->structureRepository->updatePart($action->getItems());
  }

  public function insert(IActionScope $action)
  {
    $this->structureRepository->insertPart($action->getItems());
  }

  public function delete(IActionScope $action)
  {
  }
}