<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferWriter extends AbstractLogClass
{
  /**
   * @var DaoOffer
   */
  protected $dao;

  /**
   * @var OfferParameterWriter
   */
  protected $offerParameterWriter;

  /**
   * @var AbstractWriterConfig
   */
  protected $config;

  /**
   * @var OfferDeleter
   */
  protected $offerDeleter;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();

    $this->offerDeleter = new OfferDeleter($logger);
  }

  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;
  }

  public function processOffers($productId, array $offersData)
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

  public function updateOffer($data, $offerId)
  {
    if( $attributes = $this->getAllowedUpdateAttributes($data) )
    {
      $this->dao->updateOffer($attributes, $offerId);
    }
  }

  public function deleteOffer($offerId)
  {
    $this->offerDeleter->deleteByOfferId($offerId);
  }

  /**
   * @return OfferParameterWriter
   */
  public function getOfferParameterWriter()
  {
    return $this->offerParameterWriter;
  }

  protected function insert($data, $offerParameters = array())
  {
    $offerId = $this->dao->insertOffer($data);

    if( !empty($offerParameters) )
    {
      $this->offerParameterWriter->addParameters($offerId, $offerParameters);
    }
  }

  protected function getAllowedUpdateAttributes($data)
  {
    return Arr::extract($data, $this->config->getAllowedUpdateAttributes());
  }

  protected function init()
  {
    $this->dao = new DaoOffer();
    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }
}