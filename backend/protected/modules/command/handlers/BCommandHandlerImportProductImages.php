<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BCommandHandlerImportProductImages
{
  private $path;

  public function handle($params)
  {
    Yii::import('frontend.share.components.ManyRecordInserter');
    Yii::import('frontend.share.components.SDbCommandBuilder');

    if(empty($params['filepath']) || !file_exists($params['filepath']))
      throw new CException("{$params['filepath']} отсутствует на диске");

    $this->path = $params['filepath'];

    $destinationDirectory = Yii::getPathOfAlias('frontend') . '/../f/product/';

    $service = new \argilla\command\import\images\ImportImageService();
    $directory = $service->unzip($this->path);

    $products = $service->getProducts($directory);

    $imagesSaved = [];

    foreach($products as $product)
    {
      $images = $product->getImages();
      foreach($images as $image)
      {
        if($service->isSkipImport($product->getSyncId(), $image))
          continue;

        $destination = new \argilla\command\import\images\ImageEntity($destinationDirectory, $image->getName(), $image->getType());
        if($destination->isExist())
          $destination->changeName(uniqid() . '_' . $destination->getName());

        if($service->thumb($image, $destination))
        {
          $imagesSaved[$product->getSyncId()][] = $destination;
        }
      }
    }

    $service->save($imagesSaved);
  }
}