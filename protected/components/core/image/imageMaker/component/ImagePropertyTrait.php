<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\core\image\imageMaker\component;

trait ImagePropertyTrait
{
  private $quality = 90;

  private $prefix = '';

  private $imageFile;

  private $outputDir = '';

  private $w;

  private $h;

  public function setSourceFilePath($imageFile)
  {
    $this->imageFile = $imageFile;
  }

  public function getSourceFilePath()
  {
    return $this->imageFile;
  }

  public function setQuality($quality)
  {
    $this->quality = $quality;
  }

  public function getQuality()
  {
    return $this->quality;
  }

  public function getFileName()
  {
    $fileName = basename($this->getSourceFilePath());
    $fileNameArray = explode('.', $fileName);
    $indexNameWithoutExtension = 0;
    $fileNameArray[$indexNameWithoutExtension] = $this->prefix.$fileNameArray[$indexNameWithoutExtension];
    return implode('.', $fileNameArray);
  }

  public function getPrefix()
  {
    return $this->prefix;
  }

  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }

  public function setOutputDir($outputDir)
  {
    $this->outputDir = $outputDir;
  }

  public function getOutputFilePath()
  {
    return $this->outputDir.DIRECTORY_SEPARATOR.$this->getFileName();
  }

  public function setWidth($w)
  {
    $this->w = $w;
  }

  public function setHeight($h)
  {
    $this->h = $h;
  }

  public function getWidth()
  {
    return $this->w;
  }

  public function getHeight()
  {
    return $this->h;
  }
}