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

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();

    $this->offerDeleter = new OfferDeleter($logger);
  }

  public function loadLegacyOffers($productIdList)
  {
    $this->legacyOffers = [];

    $legacyOffers = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);

    foreach($legacyOffers as $productId => $offerList)
    {
      foreach($offerList as $offer)
      {
        $this->legacyOffers[$productId][$offer['sync_id']] = $offer;
      }
    }
  }

  public function getLegacyOffers()
  {
    return $this->legacyOffers;
  }

  public function setAssignments($assignments)
  {
    $this->offerParameterUpdater->setAssignments($assignments);
  }

  public function ic

  public function update($productId, array $offersData)
  {
    $legacyOffers = $this->dao->getOffersByAttributes(array('product_id' => $productId), false, 'sync_id');

    foreach($offersData as $offer)
    {
      $offer['product_id'] = $productId;
      $offerParameters = Arr::extract($offer, 'parameters');

      if( !isset($legacyOffers[$offer['sync_id']]) )
      {
        $this->insert($offer, $offerParameters);
      }
      else
      {
        if( Arr::cut($offer, 'delete') )
          $this->deleteOffer($legacyOffers[$offer['sync_id']]['id']);
        else
          $this->updateOffer($offer, $legacyOffers[$offer['sync_id']]['id']);
      }
    }
  }

  protected function init()
  {
    $this->dao = new DaoOffer();
    $this->offerParameterUpdater = new OfferParameterUpdater($this->logger);
  }
}