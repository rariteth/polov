<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.dao.*');
/**
 * Class YandexOfferIterator
 */
class YandexOfferIterator extends SqlIterator
{
  public $catalogStructure;

  public $vendorStructure;

  public $keys = array();

  public $assignmentsGroupByProduct = array();

  public $imagesGroupByProduct = array();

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

  public function init()
  {
    $this->daoProductImage = new DaoProductImage();
    $this->daoAssignment = new DaoAssignment();
    $this->structureIndexerCreator = new StructureIndexCreator();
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
    //$product = new LiteProductModel($data);
    $product = $data;

    if( $images = Arr::get($this->imagesGroupByProduct, $product['id']))
    {
      $image = Arr::reset($images);
      if( !empty($image['name']) )
        $product->image = $image['name'];
    }

    return $product;
  }

  public function onReadItem(CEvent $event)
  {
    $this->raiseEvent('onReadItem', $event);
  }

  protected function buildOffer(array $product)
  {
    $offer = array(
      'id' => $product['id'],
      'articul' => $product['articul'],
      'available' => true,
    );

    /*$offer = array(
      'id' => $product->id,
      'articul' => $product->articul,
      'xmlId' => $product->xml_id,
      'price' => $product->getPrice(),
      'url' => $product->getUrl(),
      'categories' => $this->buildAssociationIdList($this->catalogStructure, $product->id),
      'vendors' => $this->buildAssociationIdList($this->vendorStructure, $product->id),
      'name' => XmlHelper::escape($product->getHeader()),
      'picture' => $product->getImage(),
      'available' => $product->dump >= 1 ? 1 : 0,
      'vendor' => $this->getVendor($product->id),
      'description' => $product->notice
    );*/

    return $offer;
  }

  /**
   * @param Product $product
   * @param ProductParameterName[] $productParameters
   *
   * @return array
   */
  protected function getParameters(Product $product, $productParameters)
  {
    $parameters = array();

    if( !empty($product->getArticul()) )
    {
      $parameters['article'] = array(
        'code' => 'article',
        'name' => 'Ариткул',
        'value' => $product->getArticul()
      );
    }

    if( !empty($product->offer_id) )
    {
      $parameters['offer_id'] = array(
        'code' => 'offer_id',
        'name' => 'OfferId',
        'value' => $product->offer_id
      );
    }

    foreach($productParameters as $parameter)
    {
      $code = 'param_id_'.$parameter->id;
      $parameters[$code] = array(
        'code' => $code,
        'name' => $parameter->name,
        'value' => $parameter->value
      );
    }

    return $parameters;
  }

  protected function getVendor($productId)
  {
    if( $associations = Arr::get($this->assignmentsGroupByProduct, $productId) )
    {
      $association = Arr::reset($associations);
      return $association['category_name'];
    }

    return '';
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
    $criteria->select = 'a.id, product.id AS product_id';

    $this->assignmentsGroupByProduct = array();
    $this->imagesGroupByProduct = array();

    foreach($this->daoAssignment->getAssignments($criteria) as $assignment)
    {
      $this->assignmentsGroupByProduct[$assignment['product_id']][$assignment['id']] = $assignment;
    }

    /*foreach($this->daoProductImage->getImagesByProductIdList($this->keys, 'main') as $image)
    {
      $this->imagesGroupByProduct[$image['parent']][$image['id']] = $image;
    }*/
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
}