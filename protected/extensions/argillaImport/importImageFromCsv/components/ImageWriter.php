<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

Yii::import('frontend.share.helpers.*');
Yii::import('frontend.share.exception.*');
Yii::import('frontend.extensions.argillaImport.components.exceptions.*');
Yii::import('frontend.extensions.argillaImport.components.abstracts.AbstractImportWriter');

/**
 * Class ImageWriter
 * @property string $sourcePath
 */
class ImageWriter extends AbstractLogClass
{
  /**
   * Пропускаем с предупреждением
   */
  const FILE_ACTION_SKIP_WITH_WARNING = 1;

  /**
   * Пропускаем с без предупреждения(по тихому)
   */
  const FILE_ACTION_SKIP_SILENT = 2;

  /**
   * Заменяем существующий файл
   */
  const FILE_ACTION_REPLACE_OLD = 3;

  /**
   * Переименовывает новый файл в уникальное имя
   */
  const FILE_ACTION_RENAME_NEW_FILE = 4;

  const DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING = 1;

  const DB_ACTION_EXISTING_RECORD_SKIP_SILENT = 2;

  //const DB_ACTION_EXISTING_RECORD_REPLACE = 3;

  /**
   * @var int $actionWithSameFiles действия с одинаковыми файлами (FILE_ACTION_SKIP_WITH_WARNING, FILE_ACTION_SKIP_SILENT, FILE_ACTION_REPLACE_OLD)
   */
  public $actionWithSameFiles = self::FILE_ACTION_SKIP_WITH_WARNING;

  public $actionWithExistingRecord = self::DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING;

  public $defaultJpegQuality = 95;

  /***
   * @var bool $phpThumbErrorExceptionToWarning - игнорировать phpThumb исключения
   */
  public $phpThumbErrorExceptionToWarning = true;

  /**
   * @var EPhpThumb
   */
  protected $phpThumb;

  protected $outputPath;

  /**
   * @var DaoProductImageBehavior
   */
  protected $daoImage;

  /**
   * @var CsvImageWriterConfig
   */
  protected $config;

  public function __construct(FileLogManager $logger)
  {
    parent::__construct($logger);

    $this->daoImage = new DaoProductImageBehavior();
    $this->daoImage->init();

    $outputPath = 'f/product';

    $basePath = GlobalConfig::instance()->rootPath;

    $this->outputPath = $basePath.ImportHelper::wrapInSlashBegin($outputPath);


    $this->phpThumb = Yii::createComponent(array(
      'class' => 'ext.phpthumb.EPhpThumb',
      'options' => array(
        'jpegQuality' => $this->defaultJpegQuality,
      ),
    ));

    $this->phpThumb->init();
  }


  public function setConfig(CsvImageWriterConfig $config)
  {
    $this->config = $config;
  }

  /**
   * @param ImageContainer[] $images
   * @param $productId
   */
  public function writeData(array $images, $productId)
  {
    foreach($images as $imageContainer)
    {
      try
      {
        $imageContainer->setParentId($productId);
        $this->writeItem($imageContainer);
      }
      catch(WarningException $e)
      {
        $this->logger->warning($e->getMessage());
      }
    }
  }

  protected function writeItem(ImageContainer $imageContainer)
  {
    /*  foreach($imageData as $itemData)
      {*/
        $image = $imageContainer->getImage();
        //$file = $this->config->getUploadPath().ImportHelper::wrapInSlashBegin($image);

        //if( !file_exists($file) )
//          throw new WarningException('Файл '.$file.' не найден (строка '.$itemData['rowIndex'].')');

/*        try
        {*/
          //$this->beginTransaction();

          $this->write($image, $imageContainer->getNormalizeName(), $imageContainer->getParentId(), $imageContainer->getType());

          //$this->commitTransaction();
/*        }
        catch(Exception $e)
        {*/
          //$this->rollbackTransaction();

/*          if( !($e instanceof SilentException) )
            throw $e;
        }
      }*/

  }

  protected function write($file, $fileName, $productId, $type)
  {
    $record = $this->daoImage->getImageByAttributes(array('name' => $fileName, 'parent' => $productId));
    $fileExists = $this->checkExistFile($fileName);

    if( $fileExists )
    {
      switch( $this->actionWithSameFiles )
      {
        case self::FILE_ACTION_SKIP_WITH_WARNING:
          throw new WarningException('Файл '.$fileName.' существует (старое имя '.$file.')');
          break;

        case self::FILE_ACTION_SKIP_SILENT:
          throw new SilentException('Файл '.$fileName.' существует (старое имя '.$file.')');
          break;

        case self::FILE_ACTION_RENAME_NEW_FILE:
          $fileName = $this->createUniqueFileName($fileName);
          break;

        case self::FILE_ACTION_REPLACE_OLD:
          break;
      }
    }

    if( $record )
    {
      switch( $this->actionWithExistingRecord )
      {
        case self::DB_ACTION_EXISTING_RECORD_SKIP_WITH_WARNING:
          throw new WarningException('Запись c name = '.$fileName.' и parent = '.$record['parent'].' существует (id = '.$record['id'].')');
          break;

        case self::DB_ACTION_EXISTING_RECORD_SKIP_SILENT:
          throw new SilentException('Запись c name = '.$fileName.' и parent = '.$record['parent'].' существует (id = '.$record['id'].')');
          break;

        /*        case self::DB_ACTION_EXISTING_RECORD_REPLACE:
          //to-do: Стерать все записи продукта и файлы, и записать новые
          if( $fileExists )
            $this->deleteOldImages($record['name']);

          if( $record['name'] != $fileName )
            $this->updateImageRecord($record['id'], $productId);

          $this->createImages($file, $fileName);
          break;*/
      }
    }
    else
    {
      $this->createImages($file, $fileName);

      $this->daoImage->insertImage(array(
        'parent' => $productId,
        'name' => $fileName,
        'type' => $type
      ));
    }
  }


  /**
   * @param $fileName
   *
   * @return bool
   */
  protected function checkExistFile($fileName)
  {
    return file_exists($this->outputPath.ImportHelper::wrapInSlashBegin($fileName));
  }

  protected function deleteOldImages($fileName)
  {
    foreach($this->config->getPreviews() as $preview => $sizes)
    {
      $filePath = $this->outputPath.ImportHelper::wrapInSlashBegin(($preview === 'origin' ? "" : $preview.'_').$fileName);

      if( !unlink($filePath) )
        throw new WarningException("Ошибка, не удальсь удалить файл ".$filePath);
    }
  }

  /**
   * @param $fileName
   *
   * @return string $newFileName
   */
  protected function createUniqueFileName($fileName)
  {
    return UploadHelper::prepareFileName($this->outputPath, $fileName);
  }

  protected function createImages($file, $newFileName)
  {
    foreach($this->config->getPreviews()as $preview => $sizes)
    {
      $newPath = $this->outputPath.ImportHelper::wrapInSlashBegin(($preview === 'origin' ? "" : $preview.'_').$newFileName);
      /**
       * @var EThumbnail $thumb
       */
      try
      {
        $thumb = $this->phpThumb->create($file);
        $thumb->resize($sizes[0], $sizes[1]);
        $thumb->save($newPath);
        chmod($newPath, 0775);
      }
      catch(Exception $e)
      {
        if( $this->phpThumbErrorExceptionToWarning )
          throw new WarningException($e->getMessage());
        else
          throw $e;
      }
    }
  }
}