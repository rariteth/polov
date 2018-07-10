<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\catalogExchange\repository;

use argilla\catalog\dto\Structure;

class AssignmentRepository
{
  private $dao;

  public function __construct()
  {
    $this->dao = new \DaoCommon(\DaoAssignment::PRODUCT_ASSIGNMENT_TABLE);
  }

  public function replacePart($partData)
  {
    $this->dao->delete(['product_id' => array_keys($partData)]);

    $insertor = $this->dao->createInsertor();
    /**
     * @var Structure[] $assignment
     */
    foreach($partData as $productId => $assignments)
    {
      foreach($assignments as $assignment)
      {
        $assignmentData = [
          'product_id' => $productId
        ];

        $visible = 1;

        foreach($assignment as $structure)
        {
          $assignmentData[$this->getFieldByClass($structure)] = $structure->id;
          $visible = min($visible, $structure->visible);
        }

        $assignmentData['visible'] = $visible;

        $insertor->addAttributes($assignmentData);
      }
    }

    $insertor->save(true);
  }

  private function getFieldByClass($class)
  {
    $class = explode('\\', get_class($class));

    return strtolower(end($class)).'_id';
  }
}