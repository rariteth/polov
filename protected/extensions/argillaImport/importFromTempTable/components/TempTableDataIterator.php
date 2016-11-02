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

class TempTableDataIterator extends AbstractSqlIterator
{
  const EMPTY_LIST_VALUE = '00000000-0000-0000-0000-000000000000';

  protected $parameters;

  protected $prices;

  protected $old_prices;

  protected $variants;

  protected $assignments;

  protected $offers;

  protected $offerParameters;

  protected $remainders;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  protected $properties;

  protected $groups;

  protected $warehouses;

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
    $properties = Arr::indexBy($this->dbManager->findProperties(), 'partition_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    foreach($properties as $groupId => $propertyList)
    {
      $this->properties[$groupId] = Arr::indexBy($propertyList, 'id');
    }

    $this->groups = $this->dbManager->findGroups();

    $this->warehouses = Arr::indexBy($this->dbManager->findWarehouses(), 'id');
  }

  protected function getParamsData($parameterList, $productId, $partitionId)
  {
    if( !($productParams = Arr::get($parameterList, $productId)) )
      return array();

    $resultParameters = array();

    foreach($productParams as $parameter)
    {
      try
      {
        $resultParameters[] = $this->createParamContainer($parameter, $productId, $partitionId);
      }
      catch(Exception $e)
      {
        if( $e instanceof WarningException )
          $this->logger->warning($e->getMessage());
        else if( $e instanceof SilentException );
        else
          $this->logger->error($e->getMessage());
      }
    }

   return $resultParameters;
  }

  protected function createParamContainer($parameter, $productId, $partitionId)
  {
    if( !($property = Arr::get($this->properties[$partitionId], $parameter['property_id'])) )
    {
      //throw new SilentException();
      throw new WarningException("Не найдено свойство с id = ".$parameter['property_id']." product_id = ".$productId);
    }

    $paramName = new ParamContainer($property['name'], $property['type'] == 'Справочник' ? ParamContainer::CHECKBOX : ParamContainer::TEXT);
    $value = $this->getParameterValue($parameter, $productId, $partitionId);
    $paramName->setValue($value);
    $paramName->setParamNameSyncId($parameter['property_id']);
    if( $parameter['is_last_value'] != 1 )
      $paramName->setVariantSyncId($parameter['property_value']);

    //to-do: Вынести в конфиг

    if( !empty($partitionId) )
    {
      if( !($partition = Arr::get($this->groups, $partitionId)) )
      {
        throw new CException('Не найдена группа торгового предложения partition_id = '.$partitionId);
      }

      $paramName->getParamGroup()->initByPartition($partition['id'], $partition['name']);
    }
    else
      $paramName->getParamGroup()->groupByAssignment('partition_id');

    return $paramName;
  }

  protected function getParameterValue($parameter, $productId, $partitionId)
  {
    if( $parameter['is_last_value'] == 1 )
      return $parameter['property_value'];

    if( $parameter['property_value'] == self::EMPTY_LIST_VALUE )
      return null;

    if( !($valueRecord = Arr::get($this->variants[$partitionId], $parameter['property_value']))  )
    {
      throw new WarningException("Не найден вариант с id = ".$parameter['property_value']." product_id = ".$productId);
    }

    return $valueRecord['value'];
  }

  protected function fillParameters(AggregatorContainer $dataContainer)
  {
    $parameters = $this->getParamsData($this->parameters, $dataContainer->getProductAttribute('id'), $dataContainer->getProductAttribute('partition_id'));
    $dataContainer->setParameters($parameters);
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
    $remainders = array();

    foreach($offers as $offer)
    {
      if( $price = Arr::get($prices, $offer['offer_id']) )
        $offer['price'] = $price['unit_price'];

      if( $oldPrice = Arr::get($oldPrices, $offer['offer_id']) )
        $offer['price_old'] = $oldPrice['unit_price'];

      $offer['parameters'] = $this->getParamsData($this->offerParameters, $offer['offer_id'], $offer['offer_partition_id']);
      $offersData[] = $offer;

      if( $remainder = Arr::get($this->remainders, $offer['offer_id']) )
        $remainders[$offer['offer_id']] = $remainder;
    }

    $dataContainer->setOffers($offersData);

    $dataContainer->setRemainders($remainders);
    $dataContainer->setWarehouses($this->warehouses);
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
    $this->remainders = array();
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

    $variantOffersIdList = $this->getVariantsIdList($this->offerParameters);
    $variantsIdList = $this->getVariantsIdList($this->parameters);

    $variantsIdList = CMap::mergeArray($variantsIdList, $variantOffersIdList);

    if( !empty($variantsIdList) )
      $this->variants = $this->dbManager->findProductVariants($variantsIdList);

    $this->remainders = Arr::indexBy($this->dbManager->findRemainders($offersIdList), 'offer_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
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