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

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function addOffers($productId, array $offersData)
  {
    foreach($offersData as $offer)
    {
      $data = array(
        'product_id' => $productId,
        'name' => $offer['name'],
      );

      Arr::insertIfExists($offer, $data, 'price');
      Arr::insertIfExists($offer, $data, 'price_old');
      Arr::insertIfExists($offer, $data, 'offer_id', 'sync_id');

      $offerId = $this->dao->insertOffer($data);

      if( $offerParameters =  Arr::extract($offer, 'parameters') )
        $this->offerParameterWriter->addParameters($offerId, $offerParameters);
    }
  }

  protected function init()
  {
    $this->dao = new DaoOfferBehavior();
    $this->dao->init();

    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }
}