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

  protected $rowList = ['image', 'gallery'];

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
    $preparedImageData = [];
    foreach($data as $item)
    {
      $this->splitByFileDelimiter($this->imageAggregate->prepareData($item), $preparedImageData);
    }

    $images = array();
    foreach($preparedImageData as $key => $item)
    {
      foreach(Arr::extract($item, $this->rowList) as $imageType => $file)
      {
        if( $imageContainer = $this->createImageContainer($imageType, $file, $key, Arr::get($item, 'newName')) )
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

  protected function createImageContainer($imageType, $file, $key, $newName = null)
  {
    if( empty($file) )
      return null;

    $imageContainer = new ImageContainer();
    $imageContainer->setImage($file);
    $imageContainer->setNewName($newName);

    switch($imageType)
    {
      case 'image':
        if( $key == 0 )
          $imageContainer->setType(ImageContainer::TYPE_MAIN);
        else
          $imageContainer->setType(ImageContainer::TYPE_GALLERY);
      break;

/*      case 'gallery':
        $imageContainer->setType(ImageContainer::TYPE_GALLERY);
      break;*/

      default:
        if( array_search($imageType, $this->rowList) === false )
        {
          throw new RuntimeException('Не известный тип изображения '.$imageType.' проверьте конфигурацию ini файла');
        }
        $imageContainer->setType($imageType);
      break;

      //default:
        //throw new RuntimeException('Не известный тип изображения '.$imageType.' проверьте конфигурацию ini файла');
    }

    return $imageContainer;
  }

  protected function splitByFileDelimiter($data, &$preparedImageData)
  {
    if( !($delimiter = $this->config->getFileListDelimiter()) )
    {
      $preparedImageData[] = $data;
      return;
    }

    foreach(Arr::extract($data, $this->rowList) as $imageType => $file)
    {
      if( empty($file) )
        continue;

      if( strpos($file, $delimiter) !== false )
      {
        foreach(explode($delimiter, $file) as $newFile)
        {
          $preparedImageData[] = [
            $this->config->getUniqueAttribute() => Arr::get($data, $this->config->getUniqueAttribute()),
            $imageType => $newFile,
            'newName' => Arr::get($data, 'newName')
          ];
        }
      }
      else
      {
        $preparedImageData[] = [
          $this->config->getUniqueAttribute() => Arr::get($data, $this->config->getUniqueAttribute()),
          $imageType => $file,
          'newName' => Arr::get($data, 'newName')
        ];
      }
    }
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}