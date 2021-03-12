<?php
namespace argilla\modules\offerGenerator;

use drupol\phpermutations\Generators\Combinations;
use argilla\core\buffer\Buffer;
use Yii, CDbCriteria;
use DaoProduct, DaoParameter, DaoOffer, DaoOfferParameter;
use Arr, CurrentTransaction;

Yii::import('share.components.dao.*');
Yii::import('share.components.CurrentTransaction');
Yii::import('share.helpers.Arr');

class OfferGenerator
{
  private $daoProduct;

  private $daoParameter;

  private $daoOffer;

  private $daoOfferParameter;

  /**
   * @var Buffer
   */
  private $offersBuffer;

  private $transaction;

  /**
   * @var array
   */
  private $parameterNameList;

  private $parameterVariantList;

  private $skipExists = false;

  public function __construct()
  {
    $this->daoProduct = new DaoProduct();
    $this->daoParameter = new DaoParameter();
    $this->daoOffer = new DaoOffer();
    $this->daoOfferParameter = new DaoOfferParameter();
    $this->offersBuffer = new Buffer(100);
    $this->offersBuffer->setOnFullEventHandler([$this, 'flushOffers']);
    $this->transaction = new CurrentTransaction();
    $this->parameterNameList = [];
    $this->parameterVariantList = [];
  }

  /**
   * @param array $parametersNameIdList
   *
   * @throws \Exception
   */
  public function generateByParameters(array $parametersNameIdList, $skipExists)
  {
    $this->skipExists = $skipExists;
    $this->parameterNameList = $this->daoParameter->getParametersNameByAttributes(['id' => $parametersNameIdList], false, 'id');

    $this->parameterVariantList = [];
    foreach($this->daoParameter->getVariantsByAttributes(['param_id' => $parametersNameIdList]) as $item)
    {
      $this->parameterVariantList[$item['param_id']][$item['id']] = $item;
    }

    foreach($this->combinationWithoutDuplicateParameters($parametersNameIdList) as $combination)
    {
      list($productId, $parameters) = $combination;
      $this->createOfferByParameters($productId, $parameters);
    }

    $this->offersBuffer->raiseEventOnFull();
  }

  public function generateForAllProducts()
  {
   $this->generateForProducts(null);
  }


  public function generateForProducts(array $productIdList = null)
  {
    Yii::import('share.components.product.ProductSqlIterator');

    $criteria = new CDbCriteria();
    $criteria->select = 't.id AS id';
    $criteria->alias = 't';
    $criteria->join = 'LEFT OUTER JOIN '.DaoOffer::OFFER_TABLE.' AS o ON  o.product_id = t.id';
    $criteria->condition = 'o.id IS NOT NULL';
    if( $productIdList )
      $criteria->addNotInCondition('t.id', $productIdList);

    // Праямая схема не работает, потому что добавленные новые данные влияют на итератор, поэтому реалезаця с исключением id
    $productIdWithOffers = [];
    foreach($this->daoProduct->getProductsByCriteria($criteria) as $data)
      $productIdWithOffers[$data['id']] = $data['id'];

    $criteria = new CDbCriteria();
    $criteria->select = 'id';
    $productIterator = new \ProductSqlIterator($criteria);

    foreach($productIterator as $product)
    {
      if( isset($productIdWithOffers[$product['id']]) )
        continue;

      $offer = new OfferDto();
      $offer->productId = $product['id'];
      $offer->parameters = [];
      $this->offersBuffer->add($offer);
    }
    $this->offersBuffer->raiseEventOnFull();
  }

  public function generateByAttributes()
  {

  }

  private function combinationWithoutDuplicateParameters($parametersNameIdList)
  {
    $groupedByProduct = $this->getProductByIdList($parametersNameIdList);
    foreach($groupedByProduct as $productId => $items)
    {
      $permutations = new Combinations(array_keys($items), count($parametersNameIdList));
      foreach($permutations->generator() as $parameters)
      {
        $usedParameterNameList = [];
        foreach(Arr::extract($items, $parameters) as $parameter)
        {
          if( isset($usedParameterNameList[$parameter['param_id']]) )
          {
            continue 2;
          }
          $usedParameterNameList[$parameter['param_id']] = $parameter['param_id'];
        }

        yield [$productId, Arr::extract($items, $parameters)];
      }
    }
  }

  private function createOfferByParameters($productId, $parameters)
  {
    $offer = new OfferDto();
    $offer->productId = $productId;
    $offer->parameters = $parameters;
    $this->offersBuffer->add($offer);
  }

  private function getProductByIdList(array $parametersNameIdList)
  {
    $criteria = new CDbCriteria();
    $criteria->addInCondition('param_id', $parametersNameIdList);
    if( $this->skipExists )
      $criteria->addNotInCondition('product_id', $this->getProductIdListWithOffers());
    $parametersList = $this->daoParameter->getParametersByCriteria($criteria);

    $groupedByProduct = [];

    foreach($parametersList as $item)
    {
      $groupedByProduct[$item['product_id']][$item['id']] = [
        'param_id' => $item['param_id'],
        'value' => $item['value'],
        'variant_id' => $item['variant_id']
      ];
    }

    return $groupedByProduct;
  }

  /**
   * @param OfferDto[] $offers
   *
   * @throws \Exception
   */
  public function flushOffers($offers)
  {
    $this->transaction->beginTransaction();

    try {
      $offerInsertor = $this->daoOffer->createInsertor();
      $offerParameterInsertor = $this->daoOfferParameter->createParameterInsertor();
      $groupedByProductId = Arr::indexBy($offers, 'productId', Arr::ALWAYS_ARRAY_INDEX_TYPE);
      $productIdList = array_keys($groupedByProductId);
      $productsList = $this->daoProduct->getProductsByAttributes(['id' => $productIdList], false, 'id');

      //отфильтровать торговые предложения с существующими наборами параметров ['product_id' => 'productId', 'param_id', 'value', 'variant_id']

      foreach($offers as $index => $offer)
      {
        if( !($product = Arr::get($productsList, $offer->productId)) )
        {
          unset($offers[$index]);
          continue;
        }

        $offer->syncId = 'generated_'.$index;
        $offer->name = $product['name'];
        $offer->nameSuffix = $this->createOfferName($product['name'], $offer->parameters);
        $offer->articul = $product['articul'];
        $offer->priceRaw = $product['price_raw'];
        $offer->price = $product['price'];
        $offer->priceOld = $product['price_old'];
        $offer->dump = $product['dump'];
        $offer->visible = 1;

        $offerInsertor->addAttributes($offer->toArray());
      }
      $offerInsertor->save(true);

      $criteria = new CDbCriteria();
      $criteria->addInCondition('product_id', $productIdList);
      $criteria->compare('sync_id', 'generated_', true);
      $savedOffersArray = $this->daoOffer->getOffersByCriteria($criteria);
      $this->daoOffer->updateOfferByCriteria(['sync_id' => ''], $criteria);

      foreach($savedOffersArray as $offerArray)
      {
        if( !preg_match('/^generated_(\d+)$/', $offerArray['sync_id'], $matches) )
          continue;

        /** @var OfferDto $offer */
        if( !($offer = Arr::get($offers, $matches[1])) )
          continue;

        foreach($offer->parameters as $parameter)
        {
          $parameter['offer_id'] = $offerArray['id'];
          $offerParameterInsertor->addAttributes($parameter);
        }
      }

      $offerParameterInsertor->save(true);


      $this->transaction->commitTransaction();
    }
    catch(\Exception $exception)
    {
      $this->transaction->rollbackTransaction();
      throw $exception;
    }
  }

  private function createOfferName($name, $parameters)
  {
    $nameByParam = [];
    foreach($parameters as $parameter)
    {
      $variantName = [];
      $variantName[] = $this->parameterNameList[$parameter['param_id']]['name'];
      if( !empty($parameter['variant_id']) )
        $variantName[] = $this->parameterVariantList[$parameter['param_id']][$parameter['variant_id']]['name'];
      else if( !empty($parameter['value']))
        $variantName[] = $parameter['value'];
      else
        continue;

      $nameByParam[] = implode(': ', $variantName);
    }

    if( empty($nameByParam) )
      return '';

    return mb_strtolower(implode(', ', $nameByParam));
  }

  private function getProductIdListWithOffers()
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'product_id';
    $criteria->distinct = true;

    return array_keys($this->daoOffer->getOffersByCriteria($criteria, false, 'product_id'));
  }
}