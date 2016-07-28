<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.xml
 */

/**
 * Class YandexDataProvider
 */
class YandexDataProvider extends CComponent
{
  public $catalogStructure = array('section', 'type');

  public $vendorStructure = array('category', 'collection');

  protected $offersIterator;

  protected $productCounter;

  /**
   * @var CDbCriteria $criteria
   */
  protected $criteria;

  /**
   * @var StructureTreeCreator $structureTreeCreator
   */
  protected $structureTreeCreator;

  public function __construct(CDbCriteria $productCriteria, CDbCriteria $structureCriteria)
  {
    $this->criteria = $productCriteria;
    $this->structureTreeCreator = new StructureTreeCreator($structureCriteria);
  }

  /**
   * @return array
   */
  public function getShop()
  {
    return array(
      'name'    => 'sportiv.ru',
      'company' => 'Спортивный магазин Sportiv.ru',
      'url'     => 'http://www.sportiv.ru/'
    );
  }

  /**
   * @return array
   */
  public function getCategories()
  {
    return $this->structureTreeCreator->createTree($this->catalogStructure);
  }

  /**
   * @return array
   */
  public function getVendors()
  {
    $data = $this->structureTreeCreator->createTree($this->vendorStructure);

    unset($this->structureTreeCreator);

    return $data;
  }

  /**
   * @param int $iteratorSize
   *
   * @return YandexOfferIterator
   */
  public function getOffers($iteratorSize = 100)
  {
    if( is_null($this->offersIterator) )
    {
      $this->offersIterator = new YandexOfferIterator($this->criteria, DaoProductBehavior::PRODUCT_TABLE, $iteratorSize);
      $this->offersIterator->init();
      $this->offersIterator->catalogStructure = $this->catalogStructure;
      $this->offersIterator->vendorStructure = $this->vendorStructure;

      $this->onInitIterator(new CEvent($this, array('iterator' => $this->offersIterator)));
    }

    return $this->offersIterator;
  }

  public function onInitIterator(CEvent $event)
  {
    $this->raiseEvent('onInitIterator', $event);
  }
}