<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferDeleter extends AbstractLogClass
{
  /**
   * @var DaoOffer
   */
  protected $daoOffer;

  /**
   * @var DaoOfferParameter
   */
  protected $daoOfferParameter;

  /**
   * @var DaoWarehouse
   */
  protected $daoWarehouse;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->daoOffer = new DaoOffer;
    $this->daoOfferParameter = new DaoOfferParameter();
    $this->daoWarehouse = new DaoWarehouse();
  }

  public function deleteByOfferId($offerId)
  {
    $this->daoOfferParameter->deleteParameters(['offer_id' => $offerId]);
    $this->daoOffer->deleteOffersByAttributes(['id' => $offerId]);
  }

  public function deleteByProductId($productId)
  {
    $offers = $this->daoOffer->getOffersByAttributes(['product_id' => $productId], false, 'id');

    if( !empty($offers) )
    {
      $this->daoWarehouse->deleteRemainders(['offer_sync_id' => Arr::extractColumns($offers, 'sync_id')]);
      $this->deleteByOfferId(array_keys($offers));
    }
  }
}