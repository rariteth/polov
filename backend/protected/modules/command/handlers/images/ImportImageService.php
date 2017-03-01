<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
namespace argilla\command\import\images;

class ImportImageService
{
  private $resizes = [
    'origin' => [4500, 4500],
    'big' => [1000, 500],
    'pre' => [300, 150],
    'small' => [85, 45],
  ];

  private $existMainImages = [];

  /**
   * ImportImageService constructor.
   */
  public function __construct()
  {
    $rows = \Yii::app()->db->createCommand()
      ->selectDistinct('product.sync_id, product.id')
      ->from('{{product_img}} AS img')
      ->leftJoin('{{product}} AS product', 'product.id = img.parent')
      ->where('img.type = "main"')
      ->queryAll();
    $this->existMainImages = \Arr::map($rows, 'id', 'sync_id');
  }

  /**
   * @param $syncId
   * @param ImageEntity $image
   *
   * @return bool
   */
  public function isSkipImport($syncId, ImageEntity $image)
  {
    return $image->isTypeMain() && in_array($syncId, $this->existMainImages);
  }

  /**
   * @param $directory
   *
   * @return ProductImageEntity[]
   */
  public function getProducts($directory)
  {
    $files = glob($directory . '*.csv');
    $source = reset($files);
    $repository = new CsvImageRepository($directory, basename($source));
    return $repository->getProducts();
  }

  /**
   * @param ImageEntity $source
   * @param ImageEntity $destination
   *
   * @return bool
   * @throws \Exception
   */
  public function thumb(ImageEntity $source, ImageEntity $destination)
  {
    $phpThumb = \Yii::app()->phpThumb->create($source->getPath());
    foreach($this->resizes as $prefix => $size)
    {
      $destinationName = ($prefix == 'origin' ? '' : $prefix.'_') . $destination->getName();
      $phpThumb->resize($size[0], $size[1])->save($destination->getDirectory() . $destinationName);
    }
    return true;
  }

  public function save($images)
  {
    $map = \Yii::app()->db->createCommand()
      ->select('id, sync_id')
      ->from('{{product}}')
      ->andWhere(['IN', 'sync_id', array_keys($images)])
      ->queryAll();
    $map = \Arr::map($map, 'sync_id', 'id');

    $inserter = new \ManyRecordInserter('{{product_img}}');
    foreach($images as $syncId => $images)
    {
      foreach($images as $image)
      {
        if(!isset($map[$syncId]))
          continue;

        $inserter->addAttributes([
          'parent' => $map[$syncId],
          'name' => $image->getName(),
          'type' => $image->getType(),
        ]);
      }
    }
    return $inserter->save(true);
  }

  /**
   * @param $source
   *
   * @return string
   */
  public function unzip($source)
  {
    $info = pathinfo($source);
    $destination = $info['dirname'] . '/' . $info['filename'];
    $zip = new \ZipArchive();
    if($zip->open($source) !== true)
      throw new \DomainException("Не удалось распаковать архив $info[basename]");
    $zip->extractTo($destination);
    $zip->close();
    return rtrim($destination, '/') . '/';
  }
}