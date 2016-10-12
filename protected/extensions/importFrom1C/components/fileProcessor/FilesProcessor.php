<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.exception.WarningException');
Yii::import('frontend.share.helpers.SortingHelper');
Yii::import('frontend.share.helpers.Arr');
/**
 * Class FilesProcessor
 */
class FilesProcessor
{
  public $path = 'f/import_from_1c/catalog';

  public $workDir = 'temp';

  //public $backupPath = 'f/import_from_1c/catalog/backup';

  //public $fileName = 'webdata.zip';

  //public $makeBackup = false;

  /**
   * @var FileLogManager $logger
   */
  protected $logger;

  /**
   * @var FileProcessCreatorInterface
   */
  private $fileProcessorCrater;

  /**
   * FilesProcessor constructor.
   *
   * @param FileLogManager $logger
   */
  public function __construct($logger)
  {
    $this->logger = $logger;
    $this->fileProcessorCrater = new FileProcessCreator($this->logger);
  }

  public function process()
  {
    $workDir = $this->prepareFiles($this->path);

    $files = ImportHelper::getFiles($workDir, 'xml');
    $sortedFiles = $this->sortFiles($files);
    $this->processFiles($sortedFiles);
    $this->endProcess($workDir);
  }

  protected function prepareFiles($dir)
  {
    $workDir = ImportHelper::createPath($this->path, $this->workDir);

    /*    if( file_exists($workDir) )
      throw new WarningException('Ошибка. Перед началом импорта необходимо удалить директорию '.$workDir);*/

    if( !file_exists($workDir) )
      CFileHelper::createDirectory($workDir, 0777, true);

    $files = ImportHelper::getFiles($dir, ['xml', 'zip']);

    foreach($files as $file)
    {
      $ext = CFileHelper::getExtension($file);

      if( $ext == 'zip' )
      {
        $this->unpack($file, $workDir);
        ImportHelper::delete($file);
      }
      else
      {
        //ImportHelper::removeFile($file, ImportHelper::createPath($workDir, basename($file)));
        //copy($file, ImportHelper::createPath($workDir, basename($file)));
      }
    }

    return $workDir;
  }

  protected function unpack($file, $workDir)
  {
    if( !file_exists($file) )
      throw new WarningException('Файл '.$file.' не найден');

    $unpackDir = ImportHelper::unzip($file, $workDir);
    $this->logger->log('Файл '.$file.' распакован в '.$unpackDir);

    /*
    $fileName = basename($file);
     if( $this->makeBackup )
      {
        if( !file_exists($this->backupPath) )
          CFileHelper::createDirectory($this->backupPath);

        $backupDir = ImportHelper::createPath($this->backupPath, date('Y-m'));

        if( !file_exists($backupDir) )
          CFileHelper::createDirectory($backupDir);

        $backupFile = $fileName.'.'.date('Y-m-d_\hH\mi\ss');

        rename($file, ImportHelper::createPath($backupDir, $backupFile));
      }*/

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