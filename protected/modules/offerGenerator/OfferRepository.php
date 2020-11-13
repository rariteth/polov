<?php

namespace argilla\modules\offerGenerator;

use Arr;
use DaoProduct, DaoParameter, DaoOffer, DaoOfferParameter;
use Yii, CurrentTransaction;
use Exception;

Yii::import('share.components.dao.*');
class OfferRepository
{
  private $transaction;

  private $daoProduct;

  private $daoParameter;

  private $daoOffer;

  private $daoOfferParameter;

  public function __construct()
  {
    $this->daoProduct = new DaoProduct();
    $this->daoParameter = new DaoParameter();
    $this->daoOffer = new DaoOffer();
    $this->daoOfferParameter = new DaoOfferParameter();
    $this->transaction = new CurrentTransaction();
  }

  public function getProductsByIdList($idList): array
  {
    return $this->daoProduct->getProductsByAttributes(['id' => $idList]);
  }

  /**
   * @param $syncIdList
   *
   * @return OfferDto[]
   * @throws Exception
   */
  public function getOffers($syncIdList): array
  {
    return Arr::indexBy(array_map(function ($offerData) {
      return OfferDto::createFromArray($offerData);
    }, $this->daoOffer->getOffersByAttributes(['sync_id' => $syncIdList])), 'syncId', Arr::REPLACE_INDEX_TYPE);
  }

  /**
   * @param \argilla\modules\offerGenerator\OfferDto[] $offers
   *
   * @throws Exception
   */
  public function saveOffers(array $offers): void
  {
    $currentOffersList = $this->getOffers($this->getOfferSyncIdList($offers));
    $offerInsertor = $this->daoOffer->createInsertor();

    foreach($offers as $offer)
    {
      if( $currentOffer = $this->getCurrentOffer($offer, $currentOffersList) )
      {
        if( !$offer->compare($currentOffer) )
          $this->updateOne($offer);
      }
      else
      {
        $offerInsertor->addAttributes($offer->toArray());
      }
    }

    $offerInsertor->save(true);
  }

  /**
   * @param OfferDto $offer
   *
   * @throws \CDbException
   */
  private function updateOne(OfferDto $offer): void
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('sync_id', $offer->syncId);
    $this->daoOffer->updateOfferByCriteria($offer->toArray(), $criteria);
  }

  private function getCurrentOffer(OfferDto $offer, array $currentOffersList)
  {
    return isset($currentOffersList[$offer->syncId]) ? $currentOffersList[$offer->syncId] : null;
  }

  private function getOfferSyncIdList(array $offers)
  {
    return array_unique(array_map(function (OfferDto $tdoOffer) {
      return $tdoOffer->syncId;
    }, $offers));
  }
}