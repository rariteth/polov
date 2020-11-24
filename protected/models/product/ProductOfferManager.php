<?php
use argilla\filter\components\Filter;

class ProductOfferManager
{
  public $variantNameDelimiter = ', ';

  /**
   * @var DaoOfferParameter
   */
  private $daoOfferParameter;

  public function __construct()
  {
    $this->daoOfferParameter = new DaoOfferParameter();
  }

  /**
   * @param ProductList $productList
   *
   * @throws CException
   */
  public function setOffersForProductList(ProductList $productList)
  {
    $productList->attachEventHandler('onAfterFetchData', [$this, 'onAfterProductFetchData']);
  }

  /**
   * @param array $offerIdList
   *
   * @return ParameterDto[]
   */
  public function getOfferParameters(array $offerIdList)
  {
    if( empty($offerIdList) )
      return [];

    $offerParameters = $this->daoOfferParameter->getParametersByAttributes(['offer_id' => $offerIdList], false, 'id');
    $variantsIdList = [];
    $parameterNamesIdList = [];
    $offerParameterIdListGroupedByOffers = [];
    array_walk($offerParameters, function (array $offerParameter) use (&$variantsIdList, &$parameterNamesIdList, &$offerParameterIdListGroupedByOffers) {
      $variantsIdList[$offerParameter['id']] = $offerParameter['variant_id'];
      $parameterNamesIdList[$offerParameter['id']] = $offerParameter['param_id'];
      $offerParameterIdListGroupedByOffers[$offerParameter['offer_id']][$offerParameter['param_id']][$offerParameter['id']] = $offerParameter['id'];
    });

    $variantsList = $this->daoOfferParameter->getVariantsByAttributes(['id' => array_unique($variantsIdList)], false, 'id');
    $parameterNamesList = $this->daoOfferParameter->getParametersNameByAttributes(['id' => array_unique($parameterNamesIdList)], false, 'id');

    $dtoList = [];
    foreach($offerParameterIdListGroupedByOffers as $offerId => $data)
    {
      foreach($data as $parameterNameId => $parameterIdList)
      {
        if( !($parameterName = Arr::get($parameterNamesList, $parameterNameId)) )
          continue;

        $dto = new ParameterDto();
        $dto->parameterNameId = $parameterName['id'];
        $dto->name = $parameterName['name'];
        $dto->key = $parameterName['key'];
        $dto->position = $parameterName['position'];
        foreach($parameterIdList as $parameterId)
        {
          $dto->parametersIdList[$parameterId] = $parameterId;
          if( !empty($offerParameters[$parameterId]['variant_id']) )
          {
            $dto->variants[$offerParameters[$parameterId]['variant_id']] = $variantsList[$variantsIdList[$parameterId]];
          }
          else
          {
            $dto->value = $offerParameters[$parameterId]['value'];
          }
        }

        if( !empty($dto->variants) )
        {
          uasort($dto->variants, SortingHelper::sortBy(['position', 'name']));
          $dto->variant = Arr::reset($dto->variants);
          $dto->valueList = array_map(function ($element) use ($dto) {
            return $element['name'];
          }, $dto->variants);

          $dto->value = implode($this->variantNameDelimiter, $dto->valueList);
        }


        $dtoList[$offerId][$parameterNameId] = $dto;
      }
      uasort($dtoList[$offerId], SortingHelper::sortBy(['position', 'name']));
    }

    return $dtoList;
  }

  /**
   * @param SActiveDataProvider $productDataProvider
   * @param Filter|null $filter
   *
   * @throws CException
   */
  protected function setOffers(SActiveDataProvider $productDataProvider, Filter $filter = null)
  {
    $criteria = new CDbCriteria();
    $criteria->index = 'id';
    $criteria->addInCondition('product_id', $productDataProvider->getKeys());

    $offerDataProvider = new SActiveDataProvider('ProductOffer', ['criteria' => $criteria, 'pagination' => false]);

    $offerDataProvider->attachEventHandler('onAfterFetchData', [$this, 'onAfterOfferFetchData']);
    $offers = $offerDataProvider->getData();

    $this->applyFilterForOffers($offers, $filter);
    //$remainderManager = new RemainderManager();
    //$remainderManager->setRemindersForOffers($offers);

    $groupedOffers = Arr::indexBy($offers, 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    /**
     * @var Product $product
     */
    foreach($productDataProvider->getData() as $product)
    {
      $productOffers = Arr::get($groupedOffers, $product->id, array());
      $product->setOffers($productOffers);
      //$product->setRemainderList($remainderManager->createRemainderListByOffers($product->getOffers(false)));
    }
  }

  /**
   * @param ProductOffer[] $offers
   * @param Filter|null $filter
   */
  protected function applyFilterForOffers(&$offers, Filter $filter = null)
  {
    if( !$filter )
      return;

    if( !($selectedItems = $filter->getSelectedItems(false)) )
      return;

    foreach($offers as $index => $offer)
    {
      $parameters = $offer->getParameters();

      foreach($selectedItems as $item)
      {
        /** @var ParameterDto $parameter */
        if( !($parameter = Arr::get($parameters, $item->getParent()->id)) )
          continue;

        if( !isset($parameter->variants[$item->id]) )
          unset($offers[$index]);
      }
    }
  }

  /**
   * @param CEvent $event
   *
   * @throws Exception
   */
  public function onAfterProductFetchData(CEvent $event)
  {
    /** @var ProductList $productList */
    $productList = $event->params['list'];
    if( !$productList->autoloadOffers )
      return;

    if( !$productList->getDataProvider()->model->asa('offerBehavior') )
      return;

    $this->setOffers($productList->getDataProvider(), is_array($productList->filters) ? Arr::reset($productList->filters) : null);
  }

  public function onAfterOfferFetchData(CEvent $event)
  {
    /** @var SActiveDataProvider $offerDataProvider */
    $offerDataProvider = $event->sender;
    $offerParameterList = $this->getOfferParameters($offerDataProvider->getKeys());
    /** @var ProductOffer $offer */
    foreach($offerDataProvider->getData() as $offer)
    {
      if( !($parameters = Arr::get($offerParameterList, $offer->id)) )
        continue;

      /** @var ParameterDto $parameter */
      foreach($parameters as $parameter)
      {
        $offer->addParameter($parameter);
      }
    }
  }
}