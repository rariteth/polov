<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.share.components.SqlIterator');

class TemporaryTableReader extends AbstractReader
{
  /**
   * @var DataIterator
   */
  protected $productSqlIterator;

  protected $currentRow;

  /**
   * @var CatalogAggregator
   */
  protected $aggregator;

  protected function start()
  {
    $this->logger->startTimer(get_class($this));
    $this->logger->log('Начало импорта из временных таблиц', true);

    $this->productSqlIterator = new DataIterator(new CDbCriteria(), TemporaryDbManager::PRODUCT_TABLE, $this->aggregator->getConfig()->collectItemBufferSize);
    $this->productSqlIterator->setLogger($this->logger);
    //$this->productSqlIterator->attachEventHandler('onFetchData', array($this, 'reinitAggregator'));
  }

  public function reinitAggregator($event)
  {
    // Записались не все товары
    $this->aggregator->init();
  }

  protected function process()
  {
    $this->currentRow = 0;
    $this->aggregator->init();

    foreach($this->productSqlIterator as $item)
    {
      $this->currentRow++;
      $this->aggregator->collect($item, $this->currentRow, 'test');
    }

    $this->aggregator->end();

  }

  protected function finish()
  {
    $this->logger->log('Импорт из временных таблиц завершен. Время выполнения '.$this->logger->finishTimer(get_class($this)), true);
  }
}