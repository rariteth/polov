<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.components.reader.AbstractReader');

class CsvReader extends AbstractReader
{
  protected $files = array();

  protected $dataIterator;

  /**
   * @var CsvReaderConfig
   */
  protected $config;

  public function start()
  {
    $this->logger->startTimer(get_class($this));
    $this->logger->log('Начал импорта', true);
    $this->files = ImportHelper::getFiles($this->config->getImportDirectory());

    $this->aggregator->start();
  }

  public function read()
  {
    $fileCounter = 1;

    foreach($this->files as $file)
    {
      $this->logger->log('Обработка файла '.$file.' '.($fileCounter++).'/'.count($this->files));

      try
      {
        $this->dataIterator = new CsvDataIterator($file, $this->config->getCsvDelimiter());
        $this->dataIterator->setConfig($this->config);
        $this->dataIterator->setLogger($this->logger);

        $header = $this->dataIterator->getHeader();
        $configurator = new CsvConfigurator($header, $this->config->getImportDirectory(), $file);
        $configurator->setAggregatorConfig($this->aggregator->getConfig());

        $this->aggregator->init();

        foreach($this->dataIterator as $row)
        {
          $this->aggregator->collectData($row);
        }

        $this->aggregator->finish();
      }
      catch(WarningException $e)
      {
        $this->logger->warning($e->getMessage());
      }
      /*      if( $this->fileBackup )
        $this->fileBackup->makeBackup($this->currentFile);*/
    }
  }

  public function finish()
  {
    $this->logger->log('Импорт завершен. Время выполнения '.$this->logger->finishTimer(get_class($this)), true);
  }
}