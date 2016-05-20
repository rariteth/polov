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
  protected $productSqlIterator;

  protected $currentRow;

  public function test($event)
  {

  }

  protected function start()
  {
    $this->logger->startTimer(get_class($this));
    $this->logger->log('Начало импорта из временных таблиц', true);

    $this->productSqlIterator = new DataIterator(new CDbCriteria(), TemporaryDbManager::PRODUCT_TABLE, 1000);
    $this->productSqlIterator->setLogger($this->logger);
    $this->productSqlIterator->attachEventHandler('onFetchData', array($this, 'test'));
  }

  protected function process()
  {
    $this->currentRow = 0;
    $this->aggregator->beforeProcessNewFile();
//    $this->aggregator->setHeader($this->header);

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