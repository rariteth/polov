<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\retailCrm\components\xml;

use argilla\ext\retailCrm\components\RetailCrmHelper;
use argilla\ext\retailCrm\handlers\Events;
use \Yii, \CEvent;

Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.components.xml.StructureIndexCreator');
Yii::import('frontend.share.components.SqlIterator');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.models.ProductVolume');
Yii::import('backend.modules.product.models.dump.ProductDump');
Yii::import('frontend.models.product.ProductOfferParam');

use \SqlIterator, \Arr, \DaoProductImage, \DaoAssignment, \DaoParameter, \DaoOffer, \DaoOfferParameter, \DaoWarehouse, \StructureIndexCreator;
use \CDbCriteria, \XmlHelper, \ProductDump, \ProductOfferParam;

class RetailCrmOfferIterator extends SqlIterator
{
  public $catalogStructure;

  public $keys = array();

  public $assignmentsGroupByProduct = [];

  public $imagesGroupByProduct = [];

  public $parametersGroupByProduct = [];

  public $offersGroupByProduct = [];

  public $offerParametersGroupByOffer = [];

  public $structureData = [];

  /**
   * @var StructureIndexCreator
   */
  protected $structureIndexerCreator;

  /**
   * @var DaoProductImage
   */
  protected $daoProductImage;

  /**
   * @var DaoAssignment
   */
  protected $daoAssignment;

  /**
   * @var DaoParameter
   */
  protected $daoParameter;

  /** @var  DaoOffer */
  protected $daoOffer;

  /** @var  DaoOfferParameter */
  protected $daoOfferParameter;

  /** @var  DaoWarehouse */
  protected $daoWarehouse;

  /**
   * @var RetailCrmParameters
   */
  protected $retailParameter;

  protected $paramNameList = [];

  protected $variants = [];

  protected $units = [];

  public function init()
  {
    $this->daoProductImage = new DaoProductImage();
    $this->daoAssignment = new DaoAssignment();
    $this->daoParameter = new DaoParameter();
    $this->daoOffer = new DaoOffer();
    $this->daoOfferParameter = new DaoOfferParameter();
    $this->daoWarehouse = new DaoWarehouse();

    $this->structureIndexerCreator = new StructureIndexCreator();
    $this->retailParameter = new RetailCrmParameters();

    $daoUnits = new \DaoCommon('{{product_unit}}');
    $this->units = Arr::indexBy($daoUnits->getAll(), 'id');

    $this->getParamNames();
  }

  public function current()
  {
    $offers = [];
    $product = $this->getProduct(parent::current());
    $productId = $product['id'];

    if( isset($this->offersGroupByProduct[$productId]) )
    {
      foreach($this->offersGroupByProduct[$productId] as $data)
        $offers[] = $this->buildOfferOffer($product, $data);
    }
    else
    {
      $offers[] = $this->buildProductOffer($product);
    }

    $this->onReadItem(new CEvent($this, ['item' => $product]));

    return $offers;
  }

  public function getProduct(array $data)
  {
    $product = $data;

    if( $images = Arr::get($this->imagesGroupByProduct, $product['id']) )
    {
      $image = Arr::reset($images);
      if( !empty($image['name']) )
        $product['image'] = $this->getHost().'/f/product/'.$image['name'];
    }

    return $product;
  }

  public function onReadItem(CEvent $event)
  {
    $this->raiseEvent('onReadItem', $event);
  }

  protected function buildProductOffer(array $product)
  {
    $productId = $product['id'];

    $retailOffer = [
      'id' => RetailCrmHelper::getInstance()->createOfferId($productId),
      'xmlId' => $product['sync_id'],
      'productId' => RetailCrmHelper::getInstance()->createProductId($productId),
      'price' => $this->getPrice($product['price']),
      'url' => $this->getProductUrl($product),
      'categories' => $this->buildAssociationIdList($this->catalogStructure, $productId),
      'name' => XmlHelper::escape($product['name']),
      'productName' => XmlHelper::escape($product['name']),
      'picture' => isset($product['image']) ? $product['image'] : '',
      'vendor' => $this->getStructureAttributeByProductId($productId, 'category_name'),
      'quantity' => $this->getQuantity($product),
      'productActivity' => (int)$product['dump'] === 0 ? 'N' : 'Y',
    ];

    if( isset($product['purchase_price']) )
      $retailOffer['purchasePrice'] = round($product['purchase_price']);

    $this->fillProductParameters($product, $retailOffer);

    $this->setUnit($retailOffer, $product);

    $arrayObject = new \ArrayObject($retailOffer);
    Yii::app()->eventManager->trigger(Events::MAKE_XML_OFFER, $arrayObject, $product);
    $retailOffer = $arrayObject->getArrayCopy();

    return $retailOffer;
  }

  protected function buildOfferOffer($product, $offer)
  {
    $productId = $product['id'];
    $offerId = $offer['id'];

    $retailOffer = [
      'id' => RetailCrmHelper::getInstance()->createOfferId($offerId),
      'productId' => RetailCrmHelper::getInstance()->createProductId($productId),
      'price' => $this->getPrice($product, $offer),
      'url' => $this->getOfferUrl($product, $offer),
      'categories' => $this->buildAssociationIdList($this->catalogStructure, $productId),
      'name' => XmlHelper::escape($offer['name'].' '.$offer['name_suffix']),
      'productName' => XmlHelper::escape($product['name']),
      'picture' => isset($product['image']) ? $product['image'] : '',
      'vendor' => $this->getStructureAttributeByProductId($productId, 'category_name'),
      'quantity' => $this->getQuantity($product, $offer),
      'productActivity' => (int)$offer['dump'] === 0 ? 'N' : 'Y',
    ];

    if( !empty($offer['sync_id']) )
      $retailOffer['xmlId'] = $offer['sync_id'];

    if( isset($offer['purchase_price']) )
      $retailOffer['purchasePrice'] = round($offer['purchase_price']);
    elseif( isset($product['purchase_price']) )
      $retailOffer['purchasePrice'] = round($product['purchase_price']);

    $this->fillOfferParameters($product, $offer, $retailOffer);

    $this->setUnit($retailOffer, $product);

    $arrayObject = new \ArrayObject($retailOffer);
    Yii::app()->eventManager->trigger(Events::MAKE_XML_OFFER, $arrayObject, $product, $offer);
    $retailOffer = $arrayObject->getArrayCopy();

    return $retailOffer;
  }

  protected function setUnit(&$item, $product)
  {
    if( empty($product['unit']) )
      return;

    if( !($unitData = Arr::get($this->units, $product['unit'])) )
      return;

    if( empty($unitData['retailcrm_code']) )
      return;

    $item['unit'] = [
      'code' => $unitData['retailcrm_code'],
      //'name' => '',
      //'sym' => '',
    ];
  }

  protected function getPrice($product, $offer = null)
  {
    $price = is_null($offer) ? $product['price'] : $offer['price'];
    $price = floatval($price);

    if( !empty($product['value_in_pack']) ) //количество едичиц в упаковке или канистке и т. д.
    {
      $price = $price * $product['value_in_pack'];
    }

    return round($price);
  }

  protected function getQuantity($product, $offer = null)
  {
    if( $offer )
      return (int)Arr::get($offer, 'amount', 0);

    $productId = $product['id'];

    if( isset($this->offersGroupByProduct[$productId]) )
    {
      $amounts = Arr::getColumn($this->offersGroupByProduct[$productId], 'amount');

      return array_sum($amounts);
    }

    /*if( ($quantity = Arr::get($product, 'amount_main')) !== null )
    {
      $quantity += Arr::get($product, 'amount_other');

      return $quantity;
    }*/

    return $product['dump'] == ProductDump::AVAILABLE ? 1000 : 0;
  }

  protected function getProductUrl($product)
  {
    return $this->getHost().'/p-'.$product['url'];
  }

  protected function getOfferUrl($product, $offer)
  {
    return $this->getHost().'/p-'.$product['url'].'?offer='.$offer['id'];
  }

  /**
   * @param array $product
   * @param array $ret
   *
   * @return array
   */
  protected function fillProductParameters(array $product, array &$ret)
  {
    $parameters = Arr::get($this->parametersGroupByProduct, $product['id'], []);

    //$this->retailParameter->setArticul($parameters, Arr::get($product, 'articul'));
    $this->retailParameter->setArticul($parameters, Arr::get($product, 'id'));
    $this->retailParameter->setAvailable($parameters, Arr::get($product, 'dump'));
    $this->retailParameter->setParameter($parameters, Arr::get($product, 'vendor_code'), 'Код производителя', 'vendor');

    $ret['params'] = $parameters;
  }

  /**
   * @param array $product
   * @param array $offer
   * @param array $ret
   *
   * @return array
   */
  protected function fillOfferParameters(array $product, array $offer, array &$ret)
  {
    $parameters = array_merge(
      Arr::get($this->parametersGroupByProduct, $product['id'], []),
      Arr::get($this->offerParametersGroupByOffer, $offer['id'], [])
    );

    //$this->retailParameter->setArticul($parameters, Arr::get($offer, 'articul'));
    //$this->retailParameter->setArticul($parameters, Arr::get($product, 'articul'));
    $this->retailParameter->setArticul($parameters, Arr::get($product, 'id'));
    $this->retailParameter->setAvailable($parameters, Arr::get($offer, 'dump'));
    $this->retailParameter->setParameter($parameters, Arr::get($product, 'vendor_code'), 'Код производителя', 'vendor');

    //if ($value = Arr::get($parameters, ProductOfferParam::SIZE_INT))
    //$this->retailParameter->setSize($parameters, $value);

    $ret['params'] = $parameters;
  }

  protected function buildAssociationIdList(array $structure, $productId)
  {
    $categoryIds = array();

    if( $associations = Arr::get($this->assignmentsGroupByProduct, $productId) )
    {
      foreach($associations as $association)
      {
        $parentType = null;
        $parentId = null;

        foreach($structure as $structureElement)
        {
          $key = $structureElement.'_id';

          if( !empty($association[$key]) )
          {
            $parentType = $structureElement;
            $parentId = $association[$key];
          }
        }

        if( !empty($parentType) && !empty($parentId) )
        {
          $categoryIds[] = $this->structureIndexerCreator->create($parentType, $parentId);
        }
      }
    }

    return $categoryIds;
  }

  protected function afterFetchData()
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product.id', $this->keys);
    $criteria->compare('a.default_select', 1);
    $criteria->select = 'a.id, product.id AS product_id';

    $this->assignmentsGroupByProduct = [];
    foreach($this->daoAssignment->getAssignments($criteria) as $assignment)
    {
      $this->assignmentsGroupByProduct[$assignment['product_id']][$assignment['id']] = $assignment;
    }

    $this->imagesGroupByProduct = [];
    foreach($this->daoProductImage->getImagesByAttributes(['parent' => $this->keys, 'type' => 'main']) as $image)
    {
      $this->imagesGroupByProduct[$image['parent']][$image['id']] = $image;
    }

    $this->parametersGroupByProduct = [];
    $paramList = $this->daoParameter->getParametersByAttributes(['product_id' => $this->keys, 'param_id' => array_keys($this->paramNameList)]);
    if( $paramList )
    {
      foreach($paramList as $item)
      {
        $value = !empty($item['variant_id']) ? Arr::get(Arr::get($this->variants, $item['variant_id'], []), 'name', '') : $item['value'];
        $paramId = $item['param_id'];
        $productId = $item['product_id'];
        $paramName = $this->paramNameList[$item['param_id']];

        $this->parametersGroupByProduct[$productId][$paramId] = [
          'code' => $paramName['key'],
          'name' => $paramName['name'],
          'value' => $value,
        ];
      }
    }

    $this->offersGroupByProduct = [];
    $offerList = $this->daoOffer->getOffersByAttributes(['product_id' => $this->keys]);

    $offerKeys = [];
    if( $offerList )
    {
      foreach($offerList as $item)
      {
        $this->offersGroupByProduct[$item['product_id']][$item['id']] = $item;
        $offerKeys[$item['id']] = $item['id'];
      }
    }

    if( !empty($offerKeys) )
    {
      $opList = $this->daoOfferParameter->getParametersByAttributes(['offer_id' => $offerKeys, 'param_id' => array_keys($this->paramNameList)]);
      foreach($opList as $item)
      {
        $value = !empty($item['variant_id']) ? Arr::getValue($this->variants, [$item['variant_id'], 'name']) : $item['value'];
        $paramId = $item['param_id'];
        $offerId = $item['offer_id'];
        $paramName = Arr::get($this->paramNameList, $paramId);

        $this->offerParametersGroupByOffer[$offerId][$paramId] = [
          'code' => $paramName['key'],
          'name' => $paramName['name'],
          'value' => $value,
        ];
      }
    }
  }

  protected function getParamNames()
  {
    //$this->paramNameList = $this->daoParameter->getParametersNameByAttributes(['`key`' => ['weight', 'length', 'width', 'height']], false, 'id');
    $this->paramNameList = $this->daoParameter->getParametersNameByAttributes(['`key`' => ['color', 'size', 'basket']], false, 'id');
    $this->variants = $this->daoParameter->getVariantsByAttributes(['param_id' => array_keys($this->paramNameList)], false, 'id');
  }

  protected function getStructureAttributeByProductId($productId, $attribute)
  {
    $data = Arr::get($this->assignmentsGroupByProduct, $productId, []);

    return Arr::get(Arr::reset($data), $attribute);
  }

  protected function clearCache()
  {
    $this->daoAssignment->clearAssignmentsCache();
    $this->keys = array();
    $this->assignmentsGroupByProduct = array();
    $this->imagesGroupByProduct = array();
  }

  protected function fetchData(array $data)
  {
    $this->keys = array();

    foreach($data as $item)
    {
      $this->keys[$item['id']] = $item['id'];
    }

    $this->afterFetchData();
  }

  protected function loadPage()
  {
    $this->clearCache();
    $data = parent::loadPage();
    $this->fetchData($data);

    return $data;
  }

  protected function getHost()
  {
    return Yii::app()->request->getHostInfo(env('APP_ENV') == 'dev' ? 'http' : 'https');
  }
}