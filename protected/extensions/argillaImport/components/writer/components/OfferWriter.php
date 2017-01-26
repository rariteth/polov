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


  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function setConfig(AbstractWriterConfig $config)
  {
    $this->config = $config;
  }

  public function insertOffers($productId, array $offersData)
  {
    foreach($offersData as $offer)
    {
      $offer['product_id'] = $productId;
      $offerParameters = Arr::extract($offer, 'parameters');

      $this->insert($offer, $offerParameters);
    }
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
      $this->getOfferParameterWriter()->addParameters($offerId, $offerParameters);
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