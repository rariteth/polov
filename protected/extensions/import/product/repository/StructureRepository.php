<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\product\repository;

use argilla\catalog\dto\Collection;
use samdark\hydrator\Hydrator;
use argilla\import\component\IRepository;
use Iterator;
use Yii;

Yii::import('frontend.share.helpers.AssignmentHelper');

class StructureRepository implements IRepository
{
  private $dao;

  private $hydrator;

  private $collectionHidrator;

  public function __construct()
  {
    $this->dao = new \DaoAssignment();

    $map = [
      'id' => 'id',
      'name' => 'name',
      'url' => 'url',
      'sync_id' => 'syncId',
      'visible' => 'visible'
    ];

    $this->hydrator = new Hydrator($map);
    $this->collectionHidrator = new Hydrator(array_merge($map, [
      'delivery_time' => 'deliveryTime',
      'warehouse_use' => 'warehouseUse',
      'dump' => 'dump',
      'discontinued' => 'discontinued',
      'without_products' => 'withoutProducts',
      'hide_prices' => 'hidePrices'
    ]));
  }

  public function getStructureAllByAttributes($element, $attributes = [])
  {
    $table = \AssignmentHelper::fieldToTableName($element);
    $items = $this->dao->getStructureElements($table, $attributes);

    $dtoList = [];
    $class = 'argilla\catalog\dto\\'.ucfirst($element);
    foreach($items as $item)
    {
      $dtoList[$item['id']] = $this->getHidratorByElement($element)->hydrate($item, $class);
    }

    return $dtoList;
  }

  public function getStructureAll($element)
  {
    return $this->getStructureAllByAttributes($element, []);
  }

  public function insertPart(Iterator $structure)
  {
    foreach($structure as $element)
    {
      $table = $this->getTableByClass($element);
      $data = $this->getHidratorByElement($element)->extract($element);

      $element->id = $this->dao->insertStructureElement($table, $data);
    }
  }

  public function updatePart(Iterator $structure)
  {
    foreach($structure as $element)
    {
      $table = $this->getTableByClass($element);
      $data = $this->getHidratorByElement($element)->extract($element);

      $this->dao->updateStructureElement($table, $data, ['id' => $data['id']]);
    }
  }

  /**
   * @param $element
   *
   * @return Hydrator
   */
  private function getHidratorByElement($element)
  {
    if( $element == 'collection' || $element instanceof Collection )
      return $this->collectionHidrator;

    return $this->hydrator;
  }

  private function getTableByClass($class)
  {
    $class = explode('\\', get_class($class));
    return '{{product_'.strtolower(end($class)).'}}';
  }
}