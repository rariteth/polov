<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\repository;

use argilla\catalog\dto\Dictionary;
use argilla\catalog\dto\RapportUnit;
use argilla\catalog\dto\Unit;
use argilla\catalog\dto\SizeDictionary;
use samdark\hydrator\Hydrator;

use Yii, DaoCommon;

Yii::import('frontend.share.components.dao.DaoCommon');

class ProductDictionaryRepository
{
  /**
   * @var DaoCommon[]
   */
  private $daoList;

  public function __construct()
  {
    $this->map = [
      'id' => 'id',
      'name' => 'name'
    ];

    $this->daoList['unit'] = new DaoCommon('{{product_unit}}');
    $this->daoList['sizeDictionary'] = new DaoCommon('{{product_size_dictionary}}');
    $this->hydrator = new Hydrator($this->map);
  }

  /**
   * @return Unit[]
   */
  public function getUnits()
  {
    return $this->get('unit', Unit::class);
  }

  /**
   * @return SizeDictionary[]
   */
  public function getSizeDictionary()
  {
    return $this->get('sizeDictionary', SizeDictionary::class);
  }

  /**
   * @param Dictionary[] $data
   */
  public function insertByClass($data)
  {
    foreach($data as $datum)
    {
      if( $datum instanceof Unit )
      {
        $this->insertUnits([$datum]);
      }
      else if( $datum instanceof SizeDictionary )
      {
        $this->insertDictionary([$datum]);
      }
    }
  }

  /**
   * @param Dictionary[] $data
   */
  public function insertUnits($data)
  {
    $this->insert('unit', $data);
  }

  /**
   * @param SizeDictionary[] $data
   */
  public function insertDictionary($data)
  {
    $this->insert('sizeDictionary', $data);
  }

  /**
   * @param $to
   * @param Dictionary[] $data
   */
  private function insert($to, $data)
  {
    foreach($data as $datum)
    {
      $datum->id = $this->daoList[$to]->insert(['name' => $datum->name]);
    }
  }

  private function get($from, $class)
  {
    $data = $this->daoList[$from]->getAll([]);
    $groupedById = [];
    foreach($data as $datum)
    {
      $groupedById[$datum['id']] = $this->hydrator->hydrate($datum, $class);
    }

    return $groupedById;
  }
}