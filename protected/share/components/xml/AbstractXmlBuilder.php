<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.exception.*');
Yii::import('frontend.share.components.xml.XMLWriterComponent');
Yii::import('frontend.share.components.xml.IXmlBuilder');

/**
 * Class AbstractXmlBuilder
 */
abstract class AbstractXmlBuilder implements IXmlBuilder
{
  const CP1251 = 'windows-1251';

  const UTF8 = 'UTF-8';

  public $charset = self::CP1251;

  public $itemsBufferSize = 1000;

  public $offerAttributes;

  public $cacheDurationInSeconds;

  public $iteratorSize = 1000;

  public $alwaysForce = false;

  public $watchProcess = true;

  /**
   * @var XMLWriterComponent
   */
  protected $xmlWriter;

  /**
   * @var CDataProviderIterator
   */
  protected $dataProvider;

  /**
   * @var bool $outCashedXml отдавать кэшированый файл
   */
  protected $outCashedXml = false;

  /**
   * @var argilla\core\process\ProgressProcess
   */
  protected $processManager;

  protected $shortFilePath;

  private $itemsBufferCounter = 0;

  abstract public function buildXml();

  /**
   * AbstractXmlBuilder constructor.
   * @throws ReflectionException
   */
  public function __construct()
  {
    $this->processManager = argilla\core\process\ProgressProcess::getInstance(get_called_class());
  }

  public function setFilePath($shortFilePath)
  {
    $this->shortFilePath = $shortFilePath;
  }

  public function build()
  {
    $this->checkConfiguration();

    $this->xmlWriter = new XMLWriterComponent($this->shortFilePath);

    if( $this->isCacheValid() )
    {
      $this->outCashedXml = true;

      return;
    }

    $this->xmlWriter->createFile();

    Utils::longLife(120);
    $this->xmlWriter->setIndent(true);
    $this->buildXml();
    $this->xmlWriter->renameSafeFile();
    $this->processManager->finish();
  }

  public function render()
  {
    if( file_exists($this->xmlWriter->getFilePath()) )
    {
      //ob_clean();
      header('Content-Type: application/xml; charset='.$this->charset);
      header('Content-Length: '.filesize($this->xmlWriter->getFilePath()));
      readfile($this->xmlWriter->getFilePath());
      Yii::app()->end();
    }
  }

  public function setDataProvider($dataProvider)
  {
    $this->dataProvider = $dataProvider;
  }

  /**
   * @throws CException
   * @throws RequiredPropertiesException
   */
  protected function checkConfiguration()
  {
    if( is_null($this->dataProvider) )
      throw new RequiredPropertiesException(__CLASS__, 'dataProvider');

    if( is_null($this->shortFilePath) )
      throw new RequiredPropertiesException(__CLASS__, 'filePath');

    if( $this->dataProvider instanceof CDataProviderIterator && $this->dataProvider->hasEvent('onInitIterator') )
    {
      $this->dataProvider->attachEventHandler('onInitIterator', function(CEvent $event) {

        /**
         * @var CDataProviderIterator $iterator
         */
        if( $iterator = Arr::get($event->params, 'iterator') )
        {
          $this->processManager->setProgressMaxValue($iterator->getTotalItemCount());
          $this->processManager->start();
          $iterator->attachEventHandler('onReadItem', function(CEvent $event) {
            $this->processManager->setTextStatus('Обрабатывается '.$event->params['item']['id']);
            $this->processManager->increaseProgress();
          });
        }
      });
    }
  }

  /**
   * Следить за буфером, при необходимост и обнулить
   */
  protected function watchBuffer()
  {
    if( $this->increaseBufferCounter() == $this->itemsBufferSize )
      $this->flushItemsBuffer();
  }

  private function flushItemsBuffer()
  {
    $this->xmlWriter->flush();
    $this->itemsBufferSize = 0;
  }

  private function increaseBufferCounter()
  {
    return $this->itemsBufferCounter++;
  }

  private function isCacheValid()
  {
    if( $this->alwaysForce )
      return false;

    if( Yii::app()->request->getQuery('force') === 'force' )
      return false;

    if( file_exists($this->xmlWriter->getSafeFilePath()) )
      return true;

    if( file_exists($this->xmlWriter->getFilePath()) )
    {
      if( !empty($this->cacheDurationInSeconds) && (time() - filemtime($this->xmlWriter->getFilePath()) > $this->cacheDurationInSeconds) )
        return false;

      return true;
    }

    return false;
  }
}