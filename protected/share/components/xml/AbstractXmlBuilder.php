<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.exception.*');
Yii::import('frontend.share.components.ProcessManager');
Yii::import('frontend.share.components.xml.XMLWriterComponent');

/**
 * Class AbstractXmlBuilder
 */
abstract class AbstractXmlBuilder extends CComponent
{
  const CP1251 = 'windows-1251';

  const UTF8 = 'UTF-8';

  public $charset = self::CP1251;

  public $filePath;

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
   * @var ProcessManager
   */
  protected $processManager;

  private $itemsBufferCounter = 0;

  abstract public function buildXml();

  public function __construct()
  {
    $this->processManager = new ProcessManager(get_called_class());
  }

  public function build()
  {
    $this->checkConfiguration();

    $this->xmlWriter = new XMLWriterComponent($this->filePath);

    if( $this->isCacheValid() )
    {
      $this->outCashedXml = true;
      return;
    }

    Utils::longLife(120);
    $this->xmlWriter->setIndent(true);
    $this->buildXml();
    $this->xmlWriter->renameSafeFile();
    $this->processManager->onFinish();
  }

  public function render()
  {
    header('Content-Type: application/xml; charset='.$this->charset);
    header('Content-Length: ' . filesize($this->filePath));
    readfile($this->filePath);
  }

  protected function checkConfiguration()
  {
    $this->processManager->watchProcess = $this->watchProcess;

    if( is_null($this->dataProvider) )
      throw new RequiredPropertiesException(__CLASS__, 'dataProvider');

    if( is_null($this->filePath) )
      throw new RequiredPropertiesException(__CLASS__, 'filePath');

    if( $this->dataProvider->hasEvent('onInitIterator') )
    {
      $this->dataProvider->attachEventHandler('onInitIterator', function(CEvent $event) {

        /**
         * @var CDataProviderIterator $iterator
         */
        if( $iterator = Arr::get($event->params, 'iterator') )
        {
          $this->processManager->onStart($iterator->getTotalItemCount());
          $iterator->attachEventHandler('onReadItem', function(CEvent $event) {
            $this->processManager->onUpdate($event->params['item']['id']);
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

    if( file_exists($this->xmlWriter->getSafeFilePath())  )
      return true;

    if( Yii::app()->request->getQuery('force') === 'force'  )
      return false;

    $fileName = $this->filePath;

    if( file_exists($fileName) )
    {
      if( !empty($this->cacheDurationInSeconds) && (time() - filemtime($fileName) > $this->cacheDurationInSeconds) )
        return false;

      return true;
    }

    return false;
  }
}