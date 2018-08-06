<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\imageExchange\handler;

use argilla\catalog\dto\ProductImage;
use argilla\ext\catalogExchange\data\DataValidator;
use argilla\ext\catalogExchange\data\IHandler;
use argilla\ext\catalogExchange\repository\ProductRepository;
use argilla\ext\command\CommandManager;
use argilla\ext\command\ICommand;
use argilla\ext\imageExchange\command\ImageCommandFactory;
use argilla\ext\imageExchange\repository\ProductImageRepository;
use argilla\ext\reader\Bundle;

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

  private $imageCommandFactory;

  /**
   * @var CommandManager
   */
  private $commandManager;

  public function __construct()
  {
    $this->productRepository = new ProductRepository();
    $this->productImageRepository = new ProductImageRepository();
    $this->validator = new DataValidator();
    $this->imageCommandFactory = new ImageCommandFactory();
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
      if( $this->productNotHasImage($productId, self::MAIN) )
      {
        $this->createAddCommands($images, $commandList);
      }
      else
      {
        // $actions[] = $this->createActionUpdate($productId, $images);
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
    $this->productIdList = [];
    $products = $this->productRepository->getProducts('syncId', $syncIdList);
    foreach($products as $product)
    {
      $this->productIdList[$product->syncId] = $product->id;
    }
  }

  private function fillNewImageList(Bundle $bundle)
  {
    $this->newImagesList = [];

    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->clear($item[0]);

      if( !$productId = $this->getProductId($syncId) )
      {
        //to-do: Warning продукт с $syncId не найден

        continue;
      }

      $images = $this->extractImages($this->validator->clear($item[2]), $productId);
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
    $createImage = $this->imageCommandFactory->createImage($this->imageMakerRuleGenerator($images));
    $insertRecords = $this->imageCommandFactory->createProductImageRecord($images);

    $commandList[] = $createImage;
    $commandList[] = $insertRecords;
  }

  protected function imageMakerRuleGenerator($images)
  {
    foreach($images as $image)
    {
      foreach($this->config->getImageMakerRules() as $imageMakerRule)
      {
        $newRule = clone $imageMakerRule;
        $newRule->setImageFile($this->getFullFilePath($image->name));
        $newRule->setOutputDir($this->config->getOutImagePath());

        yield $newRule;
      }
    }
  }

  private function createActionUpdate($productId, $images)
  {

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
      $syncId = $this->validator->clear($item[0]);
      $syncIdList[$syncId] = $syncId;
    }

    return $syncIdList;
  }

  private function productNotHasImage($productId, $imageType)
  {
    return empty($this->productImageList[$productId][$imageType]);
  }
}