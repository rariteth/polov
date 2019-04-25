<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\retailCrm\components\xml;

use \Yii, \CEvent;

Yii::import('frontend.share.components.dao.*');
Yii::import('frontend.share.components.xml.StructureIndexCreator');
Yii::import('frontend.share.components.SqlIterator');
Yii::import('frontend.share.helpers.*');
Yii::import('frontend.models.ProductVolume');
Yii::import('backend.modules.product.models.dump.ProductDump');

use \SqlIterator, \Arr, \DaoProductImage, \DaoAssignment, \DaoParameter, \StructureIndexCreator;
use \CDbCriteria, \XmlHelper, \ProductDump;

class RetailCrmOfferIterator extends SqlIterator
{
  public $catalogStructure;
  
  public $keys = array();
  
  public $assignmentsGroupByProduct = [];
  
  public $imagesGroupByProduct = [];
  
  public $parametersGroupByProduct = [];
  
  public $structureData = [];
  
  protected $structureIndexCreator;
  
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
  
  /**
   * @var RetailCrmParameters
   */
  protected $retailParameter;
  
  protected $paramNameList = [];
  
  protected $variants = [];
  
  public function init()
  {
    $this->daoProductImage = new DaoProductImage();
    $this->daoAssignment = new DaoAssignment();
    $this->daoParameter = new DaoParameter();
    
    $this->structureIndexerCreator = new StructureIndexCreator();
    $this->retailParameter = new RetailCrmParameters();
    $this->structureIndexCreator = new StructureIndexCreator();
    $this->getParamNames();
  }
  
  public function current()
  {
    $product = $this->getProduct(parent::current());
    
    $offers = array();
    $offers[] = $this->buildOffer($product);
    
    $this->onReadItem(new CEvent($this, array('item' => $product)));
    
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
  
  protected function buildOffer(array $product)
  {
    $offer = [
      'id' => $product['id'],
      'xmlId' => $product['sync_id'],
      'productId' => empty($product['parent']) ? $product['id'] : $product['parent'],
      'price' => round($product['price']),
      'url' => $this->getUrl($product),
      'categories' => $this->buildAssociationIdList($this->catalogStructure, $product['id']),
      'name' => XmlHelper::escape($product['name']),
      'productName' => XmlHelper::escape($product['name']),
      'picture' => isset($product['image']) ? $product['image'] : '',
      'vendor' => $this->getStructureAttributeByProductId($product['id'], 'category_name'),
      'quantity' => $this->getQuantity($product),
      'productActivity' => (int)$product['dump'] === 0 ? 'N' : 'Y',
    ];
    
    if( isset($product['purchase_price']) )
      $offer['purchasePrice'] = round($product['purchase_price']);
    
    $this->fillParameters($product, $offer);
    
    return $offer;
  }
  
  protected function getQuantity($product)
  {
    /*if( ($quantity = Arr::get($product, 'amount_main')) !== null )
    {
      $quantity += Arr::get($product, 'amount_other');

      return $quantity;
    }*/
    
    //return $product['dump'] == ProductDump::AVAILABLE ? 1000 : 0;
    return $product['dump'] == ProductDump::AVAILABLE ? 1000 : 0;
  }
  
  protected function getUrl($product)
  {
    return $this->getHost().'/p-'.$product['url'];
  }
  
  /**
   * @param array $product
   * @param array $offer
   *
   * @return array
   */
  protected function fillParameters(array $product, array &$offer)
  {
    $parameters = Arr::get($this->parametersGroupByProduct, $product['id'], []);
    
    $this->retailParameter->setArticul($parameters, Arr::get($product, 'articul'));
    $this->retailParameter->setAvailable($parameters, Arr::get($product, 'dump'));
    
    $offer['params'] = $parameters;
  }
  
  protected function buildAssociationIdList(array $structure, $productId)
  {
    $categoryIds = array();
    
    if( $associations = Arr::get($this->assignmentsGroupByProduct, $productId) )
    {
      foreach($associations as $association)
      {
        $idStructureElements = array();
        foreach($structure as $structureElement)
        {
          $idStructureIndex = $structureElement.'_id';
          
          if( !empty($association[$idStructureIndex]) )
          {
            $parentId = end($idStructureElements);
            $id = $this->structureIndexCreator->create($structureElement, $association[$idStructureIndex], $parentId);
            $idStructureElements[] = $id;
          }
        }
        if( !empty($idStructureElements) )
          $categoryIds[] = end($idStructureElements);
      }
    }
    
    return $categoryIds;
  }
  
  protected function afterFetchData()
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('product.id', $this->keys);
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
  }
  
  protected function getParamNames()
  {
    $this->paramNameList = $this->daoParameter->getParametersNameByAttributes(['`key`' => ['weight', 'length', 'width', 'height']], false, 'id');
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
    return Yii::app()->request->hostInfo;
  }
}