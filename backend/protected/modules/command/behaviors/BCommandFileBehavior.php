<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property BCommand $owner
 */
class BCommandFileBehavior extends CActiveRecordBehavior
{
  private $root;

  private $dir;

  /**
   * @return string
   */
  public function getRoot()
  {
    return $this->root;
  }

  /**
   * @param string $root
   */
  public function setRoot($root)
  {
    if(!is_dir($root))
      throw new DomainException("$root не верная корневая директория");

    $this->root = '/' .trim($root, '/');
  }

  /**
   * @return string
   */
  public function getDir()
  {
    return $this->dir;
  }

  /**
   * @param string $dir
   */
  public function setDir($dir)
  {
    $dir = trim($dir, '/');
    $path = $this->getRoot() . '/' . $dir;
    if(!is_writeable($path))
      CFileHelper::createDirectory($path, null, true);
    $this->dir = $dir;
  }

  /**
   * @return string
   */
  public function getFilename()
  {
    return $this->owner->parameters['filename'];
  }

  /**
   * @param string $filename
   */
  public function setFilename($filename)
  {
    $this->owner->parameters['filename'] = $filename;
  }

  public function getPath()
  {
    return $this->getRoot() . '/' . $this->getDir() . '/' . $this->getFilename();
  }

  public function isFileExist()
  {
    return isset($this->owner->parameters['filename']) && file_exists($this->getPath());
  }

  public function getUrl()
  {
    return Yii::app()->getFrontendUrl() . $this->getDir() . '/' . $this->getFilename();
  }
}