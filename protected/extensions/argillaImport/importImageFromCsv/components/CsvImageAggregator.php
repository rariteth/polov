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
      $imageContainer = new ImageContainer();
      $imageContainer->setImage($item['image']);

      if( $key == 0 )
        $imageContainer->setType(ImageContainer::TYPE_MAIN);
      else
        $imageContainer->setType(ImageContainer::TYPE_GALLERY);

      $images[] = $imageContainer;
    }

    $processedData = array(
      'product' => array('sync_id' => Arr::get($item, 'sync_id')),
      'images' => $images,
    );

    $this->buffer->add($processedData);
  }

  public function finish()
  {
    $this->groupCollector->finishCollection();

    parent::finish();
  }
}