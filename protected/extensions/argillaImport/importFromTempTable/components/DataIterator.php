<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.share.exception.WarningException');
Yii::import('frontend.share.components.AbstractSqlIterator');
Yii::import('frontend.share.helpers.Arr');

class DataIterator extends AbstractSqlIterator
{
  const EMPTY_LIST_VALUE = '00000000-0000-0000-0000-000000000000';

  protected $parameters;

  protected $prices;

  protected $old_prices;

  protected $variants;

  protected $assignments;

  protected $offers;

  protected $offerParameters;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  protected $properties;

  protected $groups;

  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @return AggregatorContainer
   */
  public function current()
  {
    $dataContainer = new AggregatorContainer();
    $dataContainer->setProduct(parent::current());

    $this->fillStructure($dataContainer);
    $this->fillParameters($dataContainer);
    $this->fillOffers($dataContainer);

    //$this->fillPrice($dataContainer, $this->prices, 'price');
    //$this->fillPrice($dataContainer, $this->old_prices, 'price_old');

    return $dataContainer;
  }

  public function setLogger(FileLogManager $logger)
  {
    $this->logger = $logger;
  }

  protected function init()
  {
    parent::init();

    $this->dbManager = new TemporaryDbManager();
    $this->properties = $this->dbManager->findProperties();
    $this->groups = $this->dbManager->findGroups();
  }

  protected function getParamsData($parameterList, $productId)
  {
    if( !($productParams = Arr::get($parameterList, $productId)) )
      return array();

    $resultParameters = array();

    foreach($productParams as $parameter)
    {
      try
      {
        $resultParameters[] = $this->createParamContainer($parameter, $productId);
      }
      catch(WarningException $w)
      {
        $this->logger->warning($w->getMessage());
      }
    }

   return $resultParameters;
  }

  protected function createParamContainer($parameter, $productId)
  {
    if( !($property = Arr::get($this->properties, $parameter['property_id'])) )
      throw new WarningException("Не найдено свойство с id = ".$parameter['property_id']." product_id = ".$productId);

    $paramName = new ParamContainer($property['name'], $property['type'] == 'Справочник' ? ParamContainer::CHECKBOX : ParamContainer::TEXT);
    $value = $this->getParameterValue($parameter, $productId);
    $paramName->setValue($value);
    $paramName->setParamNameSyncId($parameter['property_id']);
    if( $parameter['is_last_value'] != 1 )
      $paramName->setVariantSyncId($parameter['property_value']);

    return $paramName;
  }

  protected function getParameterValue($parameter, $productId)
  {
    if( $parameter['is_last_value'] == 1 )
      return $parameter['property_value'];

    if( $parameter['property_value'] == self::EMPTY_LIST_VALUE )
      return null;

    if( !($valueRecord = Arr::get($this->variants, $parameter['property_value']))  )
    {
      throw new WarningException("Не найден вариант с id = ".$parameter['property_value']." product_id = ".$productId);
    }

    return $valueRecord['value'];
  }

  protected function fillParameters(AggregatorContainer $dataContainer)
  {
    $parameters = $this->getParamsData($this->parameters, $dataContainer->getProductAttribute('id'));
    $dataContainer->setParameters($parameters);
  }

  protected function fillPrice(AggregatorContainer $dataContainer, $pricesList, $field)
  {
    if( !($prices = Arr::get($pricesList, $dataContainer->getProductAttribute('id'))) )
      return;

    // как обработать цены предложений???
    if( Arr::isNested($prices) )
      $price = reset($prices);
    else
      $price = $prices;

    $dataContainer->setProductAttribute($field, $price['unit_price']);
  }

  protected function fillStructure(AggregatorContainer $dataContainer)
  {
    if( !($assignment = Arr::get($this->assignments, $dataContainer->getProductAttribute('id'))) )
      return;
    $assignments = Arr::isNested($assignment) ? $assignment : array($assignment);

    $structure = array();

    foreach($assignments as $item)
    {
      if( !($structureElement = $this->getStructure($item['group_id'])) )
        continue;

      $structure[] = $structureElement;
    }

    $dataContainer->setAssignments($structure);
  }

  protected function getStructure($id)
  {
    if( !($chain = Arr::getChain($this->groups, $id)) )
      return null;

    $structure = array();

    $level = 0;
    foreach($chain as $item)
    {
      $attributeName = 'level_'.$level;

      $structure[$attributeName] = array(
        'name' => $item['name'],
        'id' => $item['id']
      );

      $level++;
    }

    return $structure;
  }

  protected function fillOffers(AggregatorContainer $dataContainer)
  {
    if( !($offers = Arr::get($this->offers, $dataContainer->getProductAttribute('id'))) )
      return;

    $prices = Arr::indexBy(Arr::get($this->prices, $dataContainer->getProductAttribute('id'), array()), 'offer_id');
    $oldPrices = Arr::indexBy(Arr::get($this->old_prices, $dataContainer->getProductAttribute('id'), array()), 'offer_id');

    $offersData = array();

    foreach($offers as $offer)
    {
      if( $price = Arr::get($prices, $offer['offer_id']) )
        $offer['price'] = $price['unit_price'];

      if( $oldPrice = Arr::get($oldPrices, $offer['offer_id']) )
        $offer['price_old'] = $oldPrice['unit_price'];

      $offer['parameters'] = $this->getParamsData($this->offerParameters, $offer['offer_id']);
      $offersData[] = $offer;
    }

    $dataContainer->setOffers($offersData);
  }

  protected function clearCache()
  {
    $this->parameters = array();
    $this->prices = array();
    $this->old_prices = array();
    $this->variants = array();
    $this->assignments = array();
    $this->offers = array();
    $this->offerParameters = array();
  }

  protected function afterFetchData()
  {
    $this->prices = Arr::indexBy($this->dbManager->findProductPrices($this->getKeys()), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $this->old_prices = Arr::indexBy($this->dbManager->findProductPrices($this->getKeys(), 'Старая розничная цена'), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
    $this->parameters = $this->dbManager->findProductParameters($this->getKeys());

    $this->assignments = $this->dbManager->findProductAssignments($this->getKeys());
    $this->offers = $this->dbManager->findProductOffers($this->getKeys());

    $offersIdList = array();
    foreach($this->offers as $offers)
    {
      foreach($offers as $offer)
        $offersIdList[$offer['offer_id']] = $offer['offer_id'];
    }

    $this->offerParameters = $this->dbManager->findProductOfferParameters($offersIdList);

    $variantOffersIsList = $this->getVariantsIdList($this->offerParameters);
    $variantsIsList = $this->getVariantsIdList($this->parameters);

    $variantsIsList = CMap::mergeArray($variantsIsList, $variantOffersIsList);

    if( !empty($variantsIsList) )
      $this->variants = $this->dbManager->findProductVariants($variantsIsList);
  }

  protected function getVariantsIdList($parameters)
  {
    $variantsIsList = array();

    foreach($parameters as $items)
    {
      foreach($items as $parameter)
      {
        if( $parameter['is_last_value'] == 1 )
          continue;

        $id = $parameter['property_value'];
        $variantsIsList[$id] = $id;
      }
    }

    return $variantsIsList;
  }
}