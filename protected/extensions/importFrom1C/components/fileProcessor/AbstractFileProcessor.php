<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.importFrom1C.components.xml.FilterXmlReader');
Yii::import('frontend.extensions.importFrom1C.components.TemporaryDbManager');
/**
 * Class AbstractFileProcessor
 */
abstract class AbstractFileProcessor
{
  /**
   * @var FilterXmlReader
   */
  protected $reader;

  /**
   * @var FileLogManager
   */
  protected $logger;

  /**
   * @var TemporaryDbManager
   */
  protected $dbManager;

  /**
   * AbstractFileProcessor constructor.
   *
   * @param FileLogManager $logger
   */
  public function __construct($logger)
  {
    $this->logger = $logger;
    $this->reader = new FilterXmlReader();
    $this->dbManager = new TemporaryDbManager();
  }

  public function processFile($file)
  {
    $this->open($file);
    $this->beforeReadData();
    $this->readData();
    $this->afterReadData();
    $this->close($file);
  }

  abstract protected function readData();

  protected function beforeReadData()
  {

  }

  protected function afterReadData()
  {

  }

  private final function open($file)
  {
    if( !($xml = $this->reader->open($file)) )
      throw new CException("Не удалось открыть файл ".$file);

    $this->logger->log("Начинается чтение файла ".$file);
  }

  private final function close($file)
  {
    $this->reader->close();
    $this->logger->log("Завершено чтение файла ".$file);
  }
}