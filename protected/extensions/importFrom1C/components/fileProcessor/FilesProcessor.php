<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.exception.WarningException');
Yii::import('frontend.share.exception.RequiredPropertiesException');
Yii::import('frontend.share.helpers.SortingHelper');
Yii::import('frontend.share.helpers.Arr');
/**
 * Class FilesProcessor
 */
class FilesProcessor extends CComponent
{
  /**
   * @var string пример 'f/import_from_1c/catalog'
   */
  public $path;

  /**
   * @var string пример 'f/import_from_1c/catalog_temp'
   */
  public $workDir;

  public $backupPath;

  /**
   * @var LogService $logger
   */
  protected $logger;

  /**
   * @var FileProcessCreatorInterface
   */
  private $fileProcessorCrater;

  /**
   * FilesProcessor constructor.
   *
   * @param LogService $logger
   *
   * @throws RequiredPropertiesException
   */
  public function __construct($logger)
  {
    $this->logger = $logger;
    $this->fileProcessorCrater = new FileProcessCreator($this->logger);
  }

  public function process()
  {
    if( empty($this->path) )
      throw new RequiredPropertiesException(__CLASS__, 'path');

    if( empty($this->workDir) )
      throw new RequiredPropertiesException(__CLASS__, 'workDir');

    $this->path = ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->path);
    $this->workDir = ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->workDir);

    if( !empty($this->backupPath) )
      $this->backupPath = ImportHelper::createPath(GlobalConfig::instance()->rootPath, $this->backupPath);

    $this->prepareFiles();
    $files = ImportHelper::getFiles($this->workDir, 'xml');
    $sortedFiles = $this->sortFiles($files);
    $this->processFiles($sortedFiles);
    $this->endProcess($this->workDir);
  }

  public function onFilesRemoved($event)
  {

  }

  protected function prepareFiles()
  {
    /*    if( file_exists($workDir) )
      throw new WarningException('Ошибка. Перед началом импорта необходимо удалить директорию '.$workDir);*/

    if( !file_exists($this->workDir) )
      CFileHelper::createDirectory($this->workDir, 0777, true);

    // Склеивает разбитые файлы на части
    //ImportHelper::concatFiles($this->path);

    $files = ImportHelper::getFiles($this->path, ['xml', 'zip']);

    foreach($files as $file)
    {
      $ext = CFileHelper::getExtension($file);

      if( $ext == 'zip' )
      {
        $this->unpack($file, $this->workDir);
      }
      else
      {
        ImportHelper::copy($file, ImportHelper::createPath($this->workDir, basename($file)));
      }

      if( $this->backupPath )
        ImportHelper::backupFile($file, $this->backupPath, true);
      else
        ImportHelper::delete($file);
    }

    $this->raiseEvent('onFilesRemoved', new CEvent($this, ['sourcePath' => $this->path]));
  }

  protected function unpack($file, $workDir)
  {
    if( !file_exists($file) )
      throw new WarningException('Файл '.$file.' не найден');

    $unpackDir = ImportHelper::unzip($file, $workDir);
    $this->logger->log('Файл '.$file.' распакован в '.$unpackDir);

    return $unpackDir;
  }

  protected function processFiles($files)
  {
    foreach($files as $file)
    {
      try
      {
        /**
         * @var AbstractFileProcessor $fileProcessor
         */
        $fileProcessor = $this->fileProcessorCrater->createFileProcessor($file);
        $fileProcessor->processFile($file);
      }
      catch(WarningException $warning)
      {
        $this->logger->warning($warning->getMessage());
      }
    }
  }

  protected function sortFiles(array $files)
  {
    $positionArray = array(
      'import' => 1,
      'offers' => 2,
      'prices' => 3,
      'rests' => 4,
    );

    uasort($files, function ($a, $b) use ($positionArray)
    {

      $aFileName = preg_replace('/(^[a-z]+).*/', '$1', basename($a));
      $bFileName = preg_replace('/(^[a-z]+).*/', '$1', basename($b));

      return SortingHelper::cmp(Arr::get($positionArray, $aFileName, 99), Arr::get($positionArray, $bFileName, 99));
    });

    return $files;
  }

  protected function endProcess($workDir)
  {
    CFileHelper::removeDirectory($workDir);
  }

}