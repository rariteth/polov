<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\repository;

use samdark\hydrator\Hydrator;
use Yii;

Yii::import('frontend.share.helpers.AssignmentHelper');
class StructureRepository
{
  private $dao;

  private $hydrator;

  public function __construct()
  {
    $this->dao = new \DaoAssignment();
    $this->hydrator = new Hydrator([
      'id' => 'id',
      'name' => 'name',
      'url' => 'url',
      'syncId' => 'sync_id',
      'visible' => 'visible'
    ]);
  }

  public function getStructureAll($element)
  {
    $table = \AssignmentHelper::fieldToTableName($element);
    $items = $this->dao->getStructureElements($table, []);

    $dtoList = [];
    $class = 'argilla\catalog\dto\\'.ucfirst($element);
    foreach($items as $item)
    {
      $dtoList[$item['id']] = $this->hydrator->hydrate($item, $class);
    }

    return $dtoList;
  }

  public function insertPart($structure)
  {
    foreach($structure as $element)
    {
      $table = $this->getTableByClass($element);
      $data = $this->hydrator->extract($element);

      $element->id = $this->dao->insertStructureElement($table, $data);
    }
  }

  private function getTableByClass($class)
  {
    $class = explode('\\', get_class($class));
    return '{{product_'.strtolower(end($class)).'}}';
  }
}