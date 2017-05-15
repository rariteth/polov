<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.components.xml.base.*');
Yii::import('frontend.share.helpers.ImportHelper');

class XMLWriterComponent extends ExtendedXmlWriter
{
  protected $safeFilePath;

  protected $filePath;

  public function __construct($filePath)
  {
    $this->filePath = ImportHelper::createAbsolutePath($filePath);
    $this->safeFilePath = $this->filePath.'.new';

    $this->prepareDir();
  }

  public function renameSafeFile()
  {
    $this->flush();

    $file = $this->getFileName();
    rename($this->safeFilePath, $file);
    @chmod($file, 0777);
  }

  public function getFileName()
  {
    return preg_replace('/(.new)$/', '', $this->safeFilePath);
  }

  public function getSafeFilePath()
  {
    return $this->safeFilePath;
  }

  public function getFilePath()
  {
    return $this->filePath;
  }

  public function createFile()
  {
    $this->openURI($this->safeFilePath);
    $this->flush();
    @chmod($this->safeFilePath, 0777);
  }

  protected function prepareDir()
  {
    $dir = pathinfo($this->safeFilePath, PATHINFO_DIRNAME);
    if( !file_exists($dir) )
    {
      mkdir($dir);
      @chmod($dir, 0777);
    }
  }
}