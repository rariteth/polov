<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.share.components.SqlIterator');

class PriceAndRemainderReader extends AbstractReader
{
  /**
   * @var OfferIterator
   */
  protected $offerIterator;

  /**
   * @var InterfaceAggregator
   */
  protected $aggregator;

  protected function start()
  {
    $this->logger->startTimer(get_class($this));
    $this->logger->log('Начало импорта из временных таблиц', true);

    $this->offerIterator = new ProductIterator(new CDbCriteria(), DaoProduct::PRODUCT_TABLE, $this->config->getPartSize());
    $this->offerIterator->priceType = '70fca0b5-2741-11e8-9629-00155d00720d';
    $this->offerIterator->oldPriceType = '1e61037c-3bae-11e8-a68f-00155d00720d';

    //$this->offerIterator = new OfferIterator(new CDbCriteria(), DaoOffer::OFFER_TABLE, $this->config->getPartSize());
    //$this->productSqlIterator->setLogger($this->logger);

    $this->aggregator->start();
  }

  protected function read()
  {
    $this->aggregator->init();

    foreach($this->offerIterator as $container)
    {
      $this->aggregator->collectData($container);
    }
  }

  protected function finish()
  {
    $this->aggregator->finish();
    $this->logger->log('Импорт из временных таблиц завершен. Время выполнения '.$this->logger->finishTimer(get_class($this)), true);
  }
}