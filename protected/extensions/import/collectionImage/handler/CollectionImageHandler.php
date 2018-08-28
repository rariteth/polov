<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\collectionImage\handler;

use argilla\catalog\dto\Collection;
use argilla\catalog\dto\Image;
use argilla\catalog\dto\ProductImage;
use argilla\import\collectionImage\command\CollectionImageUpdate;
use argilla\import\component\data\DataValidator;
use argilla\import\component\IHandler;
use argilla\import\image\command\CommandList;
use argilla\import\image\command\ProductImageInsert;
use argilla\import\image\command\ProductImageUpdate;
use argilla\import\image\handler\ImageHandlerConfig;
use argilla\import\image\imageMaker\command\Copy;
use argilla\import\image\imageMaker\command\Delete;
use argilla\import\image\imageMaker\component\ImagePropertyTrait;
use argilla\core\command\ICommand;
use argilla\core\reader\Bundle;
use argilla\import\product\repository\StructureRepository;
use Yii, UploadHelper;

Yii::import('share.helpers.UploadHelper');

class CollectionImageHandler implements IHandler
{
  /**
   * @var StructureRepository
   */
  private $collectionRepository;

  /**
   * @var DataValidator
   */
  private $validator;

  /**
   * @var [syncId => id]
   */
  private $collectionIdList;

  /**
   * @var [productId => ProductImage[]]
   */
  private $newImagesList;

  /**
   * @var Collection[]
   */
  private $collectionList;

  /**
   * @var ImageHandlerConfig
   */
  private $config;

  public function __construct()
  {
    $this->collectionRepository = new StructureRepository();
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

    foreach($this->newImagesList as $collectionId => $images)
    {
      if( !($collection = $this->collectionList[$collectionId]) )
      {
        //to-do warning не удалось найти полекцию
        continue;
      }

      if( empty($collection->image) )
      {
        $this->createAddCommands($collection, $images, $commandList);
      }
      else
      {
        $this->createUpdateCommands($collection, $images, $commandList);
      }
    }

    return $commandList;
  }

  /**
   * @param Collection $collection
   * @param Image[] $images
   * @param $commandList
   *
   * @return void
   */
  private function createAddCommands(Collection $collection, $images, &$commandList)
  {
    try
    {
      $command = new CommandList($this->createImageCommandList($images));
      $image = reset($images);
      $collection->image = $image->name;

      $command->addDependedCommand(new CollectionImageUpdate($this->collectionRepository, new \ArrayIterator([$collection])));
      $commandList[] = $command;
    }
    catch(\Exception $e)
    {

    }
  }

  private function createUpdateCommands(Collection $collection, $images, &$commandList)
  {
    try
    {
      $oldImage = new Image();
      $oldImage->name = $collection->image;
      $command = new CommandList($this->deleteImageCommandList([$oldImage]));
      $command->addDependedCommand(new CommandList($this->createImageCommandList($images)));
      $image = reset($images);
      $collection->image = $image->name;
      $command->addDependedCommand(new CollectionImageUpdate($this->collectionRepository, new \ArrayIterator([$collection])));
      $commandList[] = $command;
    }
    catch(\Exception $e)
    {

    }
  }

  private function fillCurrentData(Bundle $bundle)
  {
    $syncIdList = $this->getSyncIdList($bundle);
    $this->collectionIdList = [];
    $this->newImagesList = [];
    $this->collectionList = [];
    $collections = $this->collectionRepository->getStructureAllByAttributes('collection', ['sync_id' => $syncIdList]);
    foreach($collections as $collection)
    {
      $this->collectionIdList[$collection->syncId] = $collection->id;
      $this->collectionList[$collection->id] = $collection;
    }

    $this->fillNewImageList($bundle);
  }

  private function fillNewImageList(Bundle $bundle)
  {
    $this->newImagesList = [];

    foreach($bundle->getItems() as $item)
    {
      $syncId = $this->validator->clear($item[0]);

      if( !$collectionId = $this->getCollectionId($syncId) )
      {
        //to-do: Warning коллекция с $syncId не найдена

        continue;
      }

      $images = $this->extractImages($this->validator->clear($item[2]));
      $this->newImagesList[$collectionId] = $images;
    }
  }

  /**
   * @param Image[] $images
   *
   * @return ICommand[]
   */
  protected function createImageCommandList($images)
  {
    $commandList = [];
    foreach($images as $image)
    {
      $sourceFilePath = $this->config->getSrcImagePath().DIRECTORY_SEPARATOR.$image->name;
      if( empty($image->name) ||  !file_exists($sourceFilePath) )
        throw new \RuntimeException('Не удалсь найти файл '.$sourceFilePath);

      $image->name = UploadHelper::createUniqueFileNameIncrement($this->config->getOutImagePath(), $image->name);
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
    return $commandList;
  }

  /**
   * @param Image[] $images
   *
   * @return ICommand[]
   */
  protected function deleteImageCommandList($images)
  {
    $commandList = [];
    foreach($images as $image)
    {
      $sourceFilePath = $this->config->getOutImagePath().DIRECTORY_SEPARATOR.$image->name;

      if( !file_exists($sourceFilePath) )
        throw new \RuntimeException('Не удалсь найти файл '.$sourceFilePath);

      foreach($this->config->getTemplateCommandList() as $imageCommand)
      {
        if( $imageCommand instanceof Copy )
        {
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
   *
   * @return Image[]
   */
  private function extractImages($stringData)
  {
    $images = [];

    foreach(explode($this->config->getImageDelimiter(), $stringData) as $index => $image)
    {
      $file = $this->validator->clear($image);

      if( $this->checkFileExists($file) )
      {
        $imageObject = new Image();
        $imageObject->name = $file;
        $images[] = $imageObject;
      }
      else
      {
        //to-do: Warning file не найден
      }
    }

    return $images;
  }

  private function getCollectionId($syncId)
  {
    return isset($this->collectionIdList[$syncId]) ? $this->collectionIdList[$syncId] : null;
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
}