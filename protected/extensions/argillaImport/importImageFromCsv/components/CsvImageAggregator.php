<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class CsvImageAggregator
 */
class CsvImageAggregator extends AbstractAggregator
{
  /**
   * @var ImageAggregate
   */
  protected $imageAggregate;

  /**
   * @var GroupCollector
   */
  protected $groupCollector;

  /**
   * @var CsvImageAggregatorConfig
   */
  protected $config;

  public function init()
  {
    parent::init();

    $this->imageAggregate = $this->config->createImageAggregate();
    $this->groupCollector = new GroupCollector($this->config->getGroupBy());
    $this->groupCollector->setOnFinishCollectionHandler(array($this, 'process'));
  }

  public function collectData(AggregatorContainer $container)
  {
    $data = $container->getRawData();
    $this->groupCollector->check($data);
  }

  public function process($data)
  {
    $preparedImageData = array();
    foreach($data as $item)
    {
      $preparedImageData[] = $this->imageAggregate->prepareData($item);
    }

    $images = array();
    foreach($preparedImageData as $key => $item)
    {
      foreach(Arr::extract($item, array('image', 'gallery')) as $imageType => $file)
      {
        if( $imageContainer = $this->createImageContainer($imageType, $file, $key) )
        {
          $images[] = $imageContainer;
        }
      }
    }

    $uniqueAttribute = $this->config->getUniqueAttribute();

    $processedData = array(
      'product' => array($uniqueAttribute => Arr::get($item, $uniqueAttribute)),
      'images' => $images,
    );

    $this->buffer->add($processedData);
  }

  protected function createImageContainer($imageType, $file, $key)
  {
    if( empty($file) )
      return null;

    $imageContainer = new ImageContainer();
    $imageContainer->setImage($file);

    switch($imageType)
    {
      case 'image':
        if( $key == 0 )
          $imageContainer->setType(ImageContainer::TYPE_MAIN);
        else
          $imageContainer->setType(ImageContainer::TYPE_GALLERY);
      break;

      case 'gallery':
        $imageContainer->setType(ImageContainer::TYPE_GALLERY);
      break;

      default:
        throw new RuntimeException('Не известный тип изображения '.$imageType.' проверьте конфигурацию ini файла');
    }

    return $imageContainer;
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}