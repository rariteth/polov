<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\command;
use argilla\ext\catalogExchange\repository\IRepository;
use argilla\ext\catalogExchange\repository\StructureTreeRepository;
use argilla\ext\command\ICommand;
use Iterator;

class StructureFactory
{
  /**
   * @param Iterator $iterator
   * @param $position
   *
   * @return ReplaceAssignment
   */
  public function createInsertAssignmentCommand(Iterator $iterator, $position)
  {
    $command = new ReplaceAssignment($iterator);
    $command->setPosition($position);
    return $command;
  }

  /**
   * @param Iterator $iterator
   * @param $position
   *
   * @return ICommand
   */
  public function createInsertAssignmentTreeCommand(Iterator $iterator, $position)
  {
    $command = new InsertRecord(new StructureTreeRepository(), $iterator);
    $command->setPosition($position);
    return $command;
  }

  /**
   * @param IRepository $repository
   * @param Iterator $iterator
   * @param $position
   *
   * @return ICommand
   */
  public function createInsertStructureCommand(IRepository $repository, Iterator $iterator, $position)
  {
    $command = new InsertRecord($repository, $iterator);
    $command->setPosition($position);
    return $command;
  }
}