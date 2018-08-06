<?php
namespace argilla\import\product\repository;

use argilla\catalog\dto\Currency;
use argilla\import\component\IRepository;
use samdark\hydrator\Hydrator;
use Iterator;
use Yii, DaoCommon;

Yii::import('frontend.share.components.dao.DaoCommon');

/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CurrencyRepository implements IRepository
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

    $this->dao = new DaoCommon('{{product_currency}}');
    $this->hydrator = new Hydrator($this->map);
  }

  /**
   * @return Currency[]
   */
  public function getCurrency()
  {
    $currencies = [];
    $data = $this->dao->getAll([]);

    foreach($data as $datum)
    {
      $currencies[$datum['id']] = $this->hydrator->hydrate($datum, Currency::class);
    }

    return $currencies;
  }

  public function insertPart(Iterator $currencies)
  {

    foreach($currencies as $currency)
    {
      $currency->id = $this->dao->insert(['name' => $currency->name]);
    }
  }

  public function updatePart(Iterator $iterator)
  {
    // TODO: Implement updatePart() method.
  }
}