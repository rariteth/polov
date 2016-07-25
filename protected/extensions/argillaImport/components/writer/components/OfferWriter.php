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
   * @var DaoOfferBehavior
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

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;
  }

  public function addOffers($productId, array $offersData)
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
        $this->update($offer, $legacyOffers[$offer['sync_id']]['id']);
      }
    }
  }

  public function updateOffer($data, $offerId)
  {
    $this->update($data, $offerId);
  }

  protected function insert($data, $offerParameters = array())
  {
    $offerId = $this->dao->insertOffer($data);

    if( !empty($offerParameters) )
    {
      $this->offerParameterWriter->addParameters($offerId, $offerParameters);
    }
  }

  protected function update($data, $offerId)
  {
    $updateProductData = Arr::extract($data, $this->config->getAllowedUpdateAttributes());

    if( $updateProductData )
    {
      $this->dao->updateOffer($updateProductData, $offerId);
    }
  }

  protected function init()
  {
    $this->dao = new DaoOfferBehavior();
    $this->dao->init();

    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }
}