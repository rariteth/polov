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
  public $path = 'f/1c';

  public $backupPath = 'f/1c/backup';

  public $fileName = 'webdata.zip';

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
    $workDir = $this->unpack();
    //$workDir = 'f/1c/test';
    $files = ImportHelper::getFiles($workDir, 'xml');
    $sortedFiles = $this->sortFiles($files);
    $this->processFiles($sortedFiles);
  }

  protected function unpack()
  {
    $file = ImportHelper::wrapInSlashEnd($this->path).$this->fileName;
    if( !file_exists($file) )
      throw new Exception('Файл '.$file.' не найден');

    $unpackDir = ImportHelper::unzip($file, $this->backupPath);
    $this->logger->log('Файл '.$file.' распакован в '.$this->backupPath);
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
      'rests' => 4
    );

    uasort($files, function($a , $b) use ($positionArray) {

      $aFileName = preg_replace('/(^[a-z]+).*/', '$1', basename($a));
      $bFileName = preg_replace('/(^[a-z]+).*/', '$1', basename($b));

      return SortingHelper::cmp(Arr::get($positionArray, $aFileName, 99), Arr::get($positionArray, $bFileName, 99));
    });

    return $files;
  }


/*  public $syncFolders = 'f/sync';

  public $fileName = '1cbitrix.zip';

  /**
   * @var ConsoleFileLogger $logger
   */
  /*
  protected $logger;

  public function setLogger($logger)
  {
    $this->logger = $logger;
  }

  public function getFiles()
  {
    if( !$dataDir = $this->unpack() )
    {
      return array();
    }

    $files = CFileHelper::findFiles($dataDir, array(
      'level' => 2,
      'fileTypes' => array('xml'),
    ));

    $fileList = array();
    foreach($files as $file)
    {
      $fileName = pathinfo($file, PATHINFO_FILENAME);
      $fileList[$fileName] = $file;
    }

    return $fileList;
  }

  protected function unpack()
  {
    $zip = new ZipArchive;
    $src = $this->syncFolders . '/' . $this->fileName;
    $dstDir = $this->syncFolders.'/'.date('Y-m-d_H-i-s');

    if(!file_exists($src))
    {
      $this->logger->log('Не найден файл '.$src);
      return null;
    }

    if( $zip->open($src) === true )
    {
      $zip->extractTo($dstDir);
      $zip->close();
      $this->logger->log('Unpack archive');
      rename($src, $dstDir . '/' . $this->fileName);
      return $dstDir;
    }
    else
    {
      $this->logger->log('Can`t open archive');
    }

    return null;
  }*/
}