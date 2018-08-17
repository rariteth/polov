<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\image\imageMaker;

use argilla\import\image\imageMaker\actions\Fit;
use argilla\import\image\imageMaker\actions\Resize;

class ImageMakerRule implements IImageMakerRule
{
  private $quality = 90;

  private $prefix = '';

  private $imageFile;

  private $actions = [];

  private $outputDir = '';

  public function setSourceFilePath($imageFile)
  {
    $this->imageFile = $imageFile;
  }

  public function setQuality($quality)
  {
    $this->quality = $quality;
  }

  public function getQuality()
  {
    return $this->quality;
  }

  public function resize($w, $h)
  {
    $this->actions[] = new Resize($w, $h);
  }

  public function fit($w, $h)
  {
    $this->actions[] = new Fit($w, $h);
  }

  public function getFileName()
  {
    $fileName = basename($this->getSourceFilePath());
    $fileNameArray = explode('.', $fileName);
    $indexNameWithoutExtension = count($fileNameArray) - 2;
    $fileNameArray[$indexNameWithoutExtension] = $this->prefix.$fileNameArray[$indexNameWithoutExtension];
    return implode('.', $fileNameArray);
  }

  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }

  public function getSourceFilePath()
  {
    return $this->imageFile;
  }

  public function getActions()
  {
    return $this->actions;
  }

  public function setOutputDir($outputDir)
  {
    $this->outputDir = $outputDir;
  }

  public function getOutputDir()
  {
    return $this->outputDir;
  }
}