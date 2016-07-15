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
    $legacyOffers = $this->dao->getOffersByAttributes(array('product_id' => $productId), false, 'sync_id');

    foreach($offersData as $offer)
    {
      $data = $this->prepareData($offer, $productId);
      $offerParameters = Arr::extract($offer, 'parameters');

      if( !isset($legacyOffers[$data['sync_id']]) )
        $this->insert($data, $offerParameters);
      else
        $this->update($data);
    }
  }

  protected function prepareData($offer, $productId)
  {
    $data = array(
      'id' => $offer['inner_id'],
      'product_id' => $productId,
      'name' => $offer['name'],
    );

    Arr::insertIfExists($offer, $data, 'url');
    Arr::insertIfExists($offer, $data, 'bitrix_product_id');
    Arr::insertIfExists($offer, $data, 'articul');

    Arr::insertIfExists($offer, $data, 'price');
    Arr::insertIfExists($offer, $data, 'price_old');
    Arr::insertIfExists($offer, $data, 'offer_id', 'sync_id');

    return $data;
  }

  protected function insert($data, $offerParameters = array())
  {
    $offerId = $this->dao->insertOffer($data);

    if( !empty($offerParameters) )
    {
      $this->offerParameterWriter->addParameters($offerId, $offerParameters);
    }
  }

  protected function update($data)
  {
    $t = 4;
  }

  protected function init()
  {
    $this->dao = new DaoOfferBehavior();
    $this->dao->init();

    $this->offerParameterWriter = new OfferParameterWriter($this->logger);
  }
}