<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class OfferUpdater extends AbstractLogClass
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
    $this->legacyOffers = Arr::indexBy($this->dao->getOffersByAttributes(['product_id' => $productIdList]), 'product_id', Arr::ALWAYS_ARRAY_INDEX_TYPE);
  }

  public function getLegacyOffers()
  {
    return $this->legacyOffers;
  }

  public function setAssignments()
  {

  }

  public function update()
  {

  }

  protected function init()
  {
    $this->dao = new DaoOffer();
    $this->offerParameterUpdater = new OfferParameterUpdater($this->logger);
  }
}