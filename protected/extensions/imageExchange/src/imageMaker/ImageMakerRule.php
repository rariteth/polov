<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\ext\imageExchange\imageMaker;

use argilla\ext\imageExchange\imageMaker\actions\Resize;

class ImageMakerRule implements IImageMakerRule
{
  const ACTION_RESIZE = 'resize';

  private $quality = 90;

  private $prefix = '';

  private $imageFile;

  private $actions = [];

  private $outputDir = '';

  public function setImageFile($imageFile)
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

  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }

  public function getImageFile()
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