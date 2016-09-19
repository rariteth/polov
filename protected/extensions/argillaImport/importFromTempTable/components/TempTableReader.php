<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
Yii::import('frontend.share.components.SqlIterator');

class TempTableReader extends AbstractReader
{
  /**
   * @var TempTableDataIterator
   */
  protected $productSqlIterator;

  /**
   * @var InterfaceAggregator
   */
  protected $aggregator;

  protected function start()
  {
    $this->logger->startTimer(get_class($this));
    $this->logger->log('Начало импорта из временных таблиц', true);

    $this->productSqlIterator = new TempTableDataIterator(new CDbCriteria(), TemporaryDbManager::PRODUCT_TABLE, $this->config->getPartSize());
    $this->productSqlIterator->setLogger($this->logger);

    $this->aggregator->start();
  }

  protected function read()
  {
    $this->aggregator->init();

    foreach($this->productSqlIterator as $container)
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