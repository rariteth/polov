<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferUpdater extends OfferWriter
{
  /**
   * @var DaoOffer
   */
  protected $dao;

  /**
   * @var AbstractWriterConfig
   */
  protected $config;

  /**
   * @var OfferDeleter
   */
  protected $offerDeleter;

  /**
   * @var OfferParameterUpdater
   */
  protected $offerParameterUpdater;

  protected $legacyOffers;

  public function loadLegacyOffers($productIdList)
  {
    $this->legacyOffers = [];

    $offerIdList = [];

    $legacyOffers = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    foreach($legacyOffers as $productId => $offerList)
    {
      foreach($offerList as $offer)
      {
        $this->legacyOffers[$productId][$offer['sync_id']] = $offer;
        $offerIdList[$offer['id']] = $offer['id'];
      }
    }

    $this->getOfferParameterWriter()->loadLegacyParameters($offerIdList);
  }

  public function getLegacyOffers()
  {
    return $this->legacyOffers;
  }

  public function setAssignments($assignments)
  {
    $this->offerParameterUpdater->setAssignments($assignments);
  }

  public function isLegacy($productId, $offerSync)
  {
    return isset($this->legacyOffers[$productId][$offerSync]);
  }

  public function update($productId, array $offersData)
  {
    foreach($offersData as $offer)
    {
      $offer['product_id'] = $productId;
      $offerParameters = Arr::extract($offer, 'parameters');

      if( !isset($this->legacyOffers[$productId][$offer['sync_id']]) )
      {
        $this->insert($offer, $offerParameters);
      }
      else
      {
        if( Arr::cut($offer, 'delete') )
          $this->deleteOffer($this->legacyOffers[$productId][$offer['sync_id']]['id']);
        else
          $this->updateOffer($offer, $this->legacyOffers[$productId][$offer['sync_id']]['id']);
      }
    }
  }

  public function getOfferParameterWriter()
  {
    return $this->offerParameterUpdater;
  }

  protected function updateOffer($offer, $offerId)
  {
    $offerParameters = Arr::extract($offer, 'parameters');

    if( $attributes = $this->getAllowedUpdateAttributes($offer) )
    {
      $this->dao->updateOffer($attributes, $offerId);
    }

    if( !empty($offerParameters) )
    {
      $this->offerParameterUpdater->updateParameters($offerId, $offerParameters);
    }
  }

  protected function deleteOffer($offerId)
  {
    $this->offerDeleter->deleteByOfferId($offerId);
  }

  protected function init()
  {
    $this->dao = new DaoOffer();
    $this->offerParameterUpdater = new OfferParameterUpdater($this->logger);
    $this->offerDeleter = new OfferDeleter($this->logger);
  }
}