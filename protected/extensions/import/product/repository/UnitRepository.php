<?php
namespace argilla\ext\catalogExchange\repository;

use argilla\catalog\dto\Unit;
use samdark\hydrator\Hydrator;

use \Yii, \DaoCommon;

Yii::import('frontend.share.components.dao.DaoCommon');

/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class UnitRepository
{
  private $dao;

  private $map;

  private $hydrator;

  public function __construct()
  {
    $this->map = [
      'id' => 'id',
      'name' => 'name'
    ];

    $this->dao = new DaoCommon('{{product_unit}}');
    $this->hydrator = new Hydrator($this->map);
  }

  /**
   * @return Unit[]
   */
  public function getUnits()
  {
    $units = [];
    $data = $this->dao->getAll([]);

    foreach($data as $datum)
    {
      $units[$datum['id']] = $this->hydrator->hydrate($datum, Unit::class);
    }

    return $units;
  }

  /**
   * @param Unit[] $units
   */
  public function insertUnits($units)
  {
    foreach($units as $unit)
    {
      $unit->id = $this->dao->insert(['name' => $unit->name]);
    }
  }
}