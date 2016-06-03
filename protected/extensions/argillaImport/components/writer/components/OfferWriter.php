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

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);
    $this->init();
  }

  public function addOffers($productId, array $offersData)
  {
    foreach($offersData as $offer)
    {
      $this->dao->insertOffer(array(
        'product_id' => $productId,
        'name' => $offer['name'],
        'sync_id' => $offer['offer_id']
      ));
    }
  }

  protected function init()
  {
    $this->dao = new DaoOfferBehavior();
    $this->dao->init();
  }
}