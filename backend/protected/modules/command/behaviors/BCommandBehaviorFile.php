<?php


/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property BCommand $owner
 */
class BCommandBehaviorFile extends CActiveRecordBehavior
{
  private $directory;

  private $webDirectory;

  private $filename;

  public function setWebDirectory($value)
  {
    $this->webDirectory = Yii::app()->getFrontendUrl() . trim($value, '/');
  }

  public function getWebDirectory()
  {
    return $this->webDirectory;
  }

  public function setDirectory($value)
  {
    $value = Yii::getPathOfAlias('frontend') . '/../' . trim($value, '/');
    $real = realpath($value);
    if($real === false)
      throw new CException("{$value} не существует");

    $this->directory = $real;
  }

  public function getDirectory()
  {
    return $this->directory;
  }

  public function setFilename($value)
  {
    return $this->filename = $value;
  }

  public function getFilename()
  {
    return $this->filename;
  }

  public function isExist()
  {
    $filename = $this->getFilename();
    $dir = $this->getDirectory();
    return $filename !== null && $dir !== null && file_exists($dir . '/' . $filename);
  }

  public function getFilePath()
  {
    return $this->getDirectory() . '/' . $this->getFilename();
  }

  public function getFileUrl()
  {
    return $this->getWebDirectory() . '/' . $this->getFilename();
  }





}