<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\image\handler;

use argilla\catalog\dto\ProductImage;
use argilla\core\image\imageMaker\command\CancelFileNameReservation;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\core\command\CommandList;
use argilla\import\image\command\ProductImageInsert;
use argilla\import\image\command\ProductImageUpdate;
use argilla\core\image\imageMaker\command\Copy;
use argilla\core\image\imageMaker\command\Delete;
use argilla\core\image\imageMaker\component\ImagePropertyTrait;
use argilla\import\product\repository\ProductRepository;
use argilla\core\command\ICommand;
use argilla\import\image\repository\ProductImageRepository;
use argilla\core\reader\Bundle;
use Yii, UploadHelper;

Yii::import('share.helpers.UploadHelper');

class ProductImageHandler implements IHandler
{
  const MAIN = 'main';

  const OTHER = 'gallery';

  /**
   * @var ProductRepository
   */
  private $productRepository;

  /**
   * @var ProductImageRepository
   */
  private $productImageRepository;

  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var [syncId => productId]
   */
  private $productIdList;

  /**
   * @var [productId => ProductImage[]]
   */
  private $newImagesList;

  /**
   * @var [productId => [type => ProductImage[]]]
   */
  private $productImageList;

  /**
   * @var ImageHandlerConfig
   */
  private $config;

  public function __construct()
  {
    $this->productRepository = new ProductRepository();
    $this->productImageRepository = new ProductImageRepository();
    $this->validator = new DataValidator();
  }

  public function setImageHandlerConfig(ImageHandlerConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @param Bundle $bundle
   *
   * @return ICommand[]
   * @throws \Exception
   */
  public function createCommandList(Bundle $bundle)
  {
    $this->fillCurrentData($bundle);

    $commandList = [];

    foreach($this->newImagesList as $productId => $images)
    {
      if( $this->productHasNotImage($productId, self::MAIN) )
      {
        $this->createAddCommands($images, $commandList);
      }
      else // Замена работает только для основных фото, по требованиям задачи
      {
        $this->createUpdateCommands([$this->productImageList[$productId][self::MAIN]], [reset($images)], $commandList);
      }
    }

    return $commandList;
  }

  private function fillCurrentData(Bundle $bundle)
  {
    $syncIdList = $this->getSyncIdList($bundle);

    $this->fillProductIdList($syncIdList);
    $this->fillProductImageList();
    $this->fillNewImageList($bundle);
  }

  private function fillProductIdList($syncIdList)
  {
    $uniqueFieldName = 'id';
    //$uniqueFieldName = 'syncId';

    $this->productIdList = [];
    $products = $this->productRepository->getProducts($uniqueFieldName, $syncIdList);
    foreach($products as $product)
    {
      $this->productIdList[$product->{$uniqueFieldName}] = $product->id;
    }
  }

  private function fillNewImageList(Bundle $bundle)
  {
    $this->newImagesList = [];

    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->clear($item[$this->config->getIdColumnIndex()]);

      if( !$productId = $this->getProductId($syncId) )
      {
        //to-do: Warning продукт с $syncId не найден

        continue;
      }

      $images = $this->extractImages($this->validator->clear($item[$this->config->getImageColumnIndex()]), $productId);
      $this->newImagesList[$productId] = $images;
    }
  }

  private function fillProductImageList()
  {
    $images = $this->productImageRepository->getProductImageAll(['parent' => $this->productIdList]);

    $this->productImageList = [];

    foreach($images as $image)
    {
      $this->productImageList[$image->parent][$image->type] = $image;
    }
  }

  /**
   * @param ProductImage[] $images
   * @param $commandList
   *
   * @return void
   */
  private function createAddCommands($images, &$commandList)
  {
    try
    {
      $command = new CommandList($this->createImageCommandList($images));
      $command->addDependedCommand(new ProductImageInsert($this->productImageRepository, new \ArrayIterator($images)));
      $commandList[] = $command;
    }
    catch(\Exception $e)
    {
      $this->config->getLogger()->error($e->getMessage());
    }
  }

  private function createUpdateCommands($oldImages, $images, &$commandList)
  {
    try
    {
      $command = new CommandList($this->deleteImageCommandList($oldImages));
      $command->addDependedCommand(new CommandList($this->createImageCommandList($images)));

      $mainOldImage = $this->filterTypeMain($oldImages);
      $mainNewImage = $this->filterTypeMain($images);

      $mainOldImage->name = $mainNewImage->name;

      $command->addDependedCommand(new ProductImageUpdate($this->productImageRepository, new \ArrayIterator([$mainOldImage])));
      $commandList[] = $command;
    }
    catch(\Exception $e)
    {
      $this->config->getLogger()->error($e->getMessage());
    }
  }

  /**
   * @param ProductImage[] $images
   *
   * @return ICommand[]
   */
  protected function createImageCommandList($images)
  {
    $commandList = [];
    $cancelReservedCommandList = [];

    foreach($images as $image)
    {
      $sourceFilePath = $this->config->getSrcImagePath().DIRECTORY_SEPARATOR.$image->name;
      if( empty($image->name) || !file_exists($sourceFilePath) )
        throw new \RuntimeException('Не удалсь найти файл '.$sourceFilePath);

      //баг при формировании уникального имени для имен заканчивающихся на _[цифра] пример: test2/1313520/planshet_apple_ipad_2_64gb_wifi_3g_chernyj_5.jpg
      $image->name = UploadHelper::createUniqueFileNameIncrement($this->config->getOutImagePath(), $image->name,  true);
      $cancelReservedCommandList[] = new CancelFileNameReservation($this->config->getOutImagePath(), $image->name);

      $outputFile = $this->config->getOutImagePath().DIRECTORY_SEPARATOR.$image->name;

      foreach($this->config->getTemplateCommandList() as $imageCommand)
      {
        if( $imageCommand instanceof Copy )
        {
          $command = new Copy($sourceFilePath, $outputFile);
        }
        else
        {
          /** @var ImagePropertyTrait $command */
          $command = clone $imageCommand;
          $command->setSourceFilePath($outputFile);
          $command->setOutputDir($this->config->getOutImagePath());
        }

        $commandList[] = $command;
      }
    }

    if( !empty($cancelReservedCommandList) )
      $commandList = array_merge($commandList, $cancelReservedCommandList);

    return $commandList;
  }

  protected function deleteImageCommandList($images)
  {
    $commandList = [];
    foreach($images as $image)
    {
      $sourceFilePath = $this->config->getOutImagePath().DIRECTORY_SEPARATOR.$image->name;

      /*      if( !file_exists($sourceFilePath) )
              throw new \RuntimeException('Не удалсь найти файл '.$sourceFilePath);*/

      foreach($this->config->getTemplateCommandList() as $imageCommand)
      {
        if( $imageCommand instanceof Copy )
        {
          if( !file_exists($sourceFilePath) )
            continue;

          $command = new Delete($sourceFilePath);
        }
        else
        {
          /** @var ImagePropertyTrait $tmpCommand */
          $tmpCommand = clone $imageCommand;
          $tmpCommand->setOutputDir($this->config->getOutImagePath());
          $tmpCommand->setSourceFilePath($sourceFilePath);

          if( !file_exists($tmpCommand->getOutputFilePath()) )
            continue;

          $command = new Delete($tmpCommand->getOutputFilePath());
        }

        $commandList[] = $command;
      }
    }

    return $commandList;
  }

  /**
   * @param $stringData
   * @param $productId
   *
   * @return ProductImage[]
   */
  private function extractImages($stringData, $productId)
  {
    $images = [];

    foreach(explode($this->config->getImageDelimiter(), $stringData) as $index => $image)
    {
      $file = $this->validator->clear($image);

      if( $this->checkFileExists($file) )
      {
        $productImage = new ProductImage();
        $productImage->name = $file;
        $productImage->parent = $productId;
        $productImage->type = $index == 0 ? self::MAIN : self::OTHER;

        $images[] = $productImage;
      }
      else
      {
        //to-do: Warning file не найден
      }
    }

    return $images;
  }

  private function getProductId($syncId)
  {
    return isset($this->productIdList[$syncId]) ? $this->productIdList[$syncId] : null;
  }

  private function checkFileExists($file)
  {
    return file_exists($this->getFullFilePath($file));
  }

  private function getFullFilePath($file)
  {
    return realpath($this->config->getSrcImagePath().DIRECTORY_SEPARATOR.$file);
  }

  /**
   * @param Bundle $bundle
   *
   * @return array
   */
  private function getSyncIdList(Bundle $bundle)
  {
    $syncIdList = [];

    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->clear($item[$this->config->getIdColumnIndex()]);
      $syncIdList[$syncId] = $syncId;
    }

    return $syncIdList;
  }

  private function productHasNotImage($productId, $imageType)
  {
    return empty($this->productImageList[$productId][$imageType]);
  }

  /**
   * @param ProductImage[] $images
   *
   * @return ProductImage
   */
  private function filterTypeMain($images)
  {
    $main = array_filter($images, function (ProductImage $image) {
      return $image->type == self::MAIN;
    });

    if( empty($main) )
      throw new \RuntimeException('Ошибка не удалось найти запись с типом main');

    return reset($main);
  }
}