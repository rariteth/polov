<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\handler;

use argilla\import\image\imageMaker\IImageMaker;
use argilla\import\image\imageMaker\IImageMakerRule;

class ImageHandlerConfig
{
  private $srcImagePath;

  private $outImagePath;

  /**
   * @var IImageMakerRule[]
   */
  private $imageMakerRules = [];

  private $imageMaker;

  /**
   * @return mixed
   */
  public function getOutImagePath()
  {
    return $this->outImagePath;
  }

  /**
   * @param mixed $outImagePath
   */
  public function setOutImagePath($outImagePath)
  {
    $this->outImagePath = $this->getImagePath($outImagePath);
  }

  private $imageDelimiter = ',';

  /**
   * @return mixed
   */
  public function getSrcImagePath()
  {
    return $this->srcImagePath;
  }

  /**
   * @param mixed $imagePath
   */
  public function setSrcImagePath($imagePath)
  {
    $this->srcImagePath = $this->getImagePath($imagePath);
  }

  /**
   * @return string
   */
  public function getImageDelimiter()
  {
    return $this->imageDelimiter;
  }

  /**
   * @param string $imageDelimiter
   */
  public function setImageDelimiter($imageDelimiter)
  {
    $this->imageDelimiter = $imageDelimiter;
  }

  /**
   * @param IImageMakerRule $imageMakerRule
   */
  public function addImageMakerRules(IImageMakerRule $imageMakerRule)
  {
    $this->imageMakerRules[] = $imageMakerRule;
  }

  /**
   * @return IImageMakerRule[]
   */
  public function getImageMakerRules()
  {
    return $this->imageMakerRules;
  }

  public function setImageMaker(IImageMaker $imageMaker)
  {
    $this->imageMaker = $imageMaker;
  }

  /**
   * @return IImageMaker
   */
  public function getImageMaker()
  {
    return $this->imageMaker;
  }

  private function getImagePath($imagePath)
  {
    $path = rtrim($imagePath, '\\/');

    $this->checkPath($path);

    return realpath($path);
  }

  private function checkPath($path)
  {
    if( !file_exists($path) )
      throw new \RuntimeException('Путь '.$path.' не существует');
  }
}