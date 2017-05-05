<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.xml
 */
//Yii::import('ext.retailcrm.components.product.RetailCrmProductList');
namespace argilla\ext\retailCrm\components;

use \CComponent, \Yii, \CDbCriteria;
Yii::import('frontend.share.components.xml.ShopXmlElement');
Yii::import('frontend.share.components.xml.StructureTreeCreator');
Yii::import('frontend.share.components.dao.*');
use \ShopXmlElement, \StructureTreeCreator, \DaoProduct;

/**
 * Class RetailCrmDataProvider
 */
class RetailCrmDataProvider extends CComponent
{
  public $catalogStructure = array('section');

  protected $criteria;

  protected $productCounter;

  protected $offersIterator;

  /**
   * @var ShopXmlElement
   */
  protected $shop;

  /**
   * @var StructureTreeCreator $structureTreeCreator
   */
  protected $structureTreeCreator;

  public function __construct(CDbCriteria $criteria)
  {
    $this->criteria = $criteria;
    $this->structureTreeCreator = new StructureTreeCreator($criteria);
  }

  public function setShop(ShopXmlElement $shop)
  {
    $this->shop = $shop;
  }

  /**
   * @return array
   */
  public function getShopData()
  {
    return $this->shop->getData();
  }

  /**
   * @return array
   */
  public function getCategories()
  {
    return $this->structureTreeCreator->createTree($this->catalogStructure);
  }

  /**
   * @param int $iteratorSize
   *
   * @return RetailCrmOfferIterator
   */
  public function getOffers($iteratorSize = 100)
  {
    if( is_null($this->offersIterator) )
    {
      $this->offersIterator = new RetailCrmOfferIterator($this->criteria, DaoProduct::PRODUCT_TABLE, $iteratorSize);
      $this->offersIterator->init();
      $this->offersIterator->catalogStructure = $this->catalogStructure;
     // $this->onInitIterator(new CEvent($this, array('iterator' => $this->offersIterator)));
    }

    return $this->offersIterator;
  }
}