<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\import\image\imageMaker\IImageMaker;
use Iterator;

class ImageCommandFactory
{
  /**
   * @var IImageMaker
   */
  private $imageMaker;

  public function setImageMaker(IImageMaker $imageMaker)
  {
    $this->imageMaker = $imageMaker;
  }

  /**
   * @param Iterator $imageRuleIterator
   *
   * @return CreateImage
   */
  public function createImage(Iterator $imageRuleIterator)
  {
    return new CreateImage($this->imageMaker, $imageRuleIterator);
  }

  /**
   * @param $iterator
   *
   * @return ProductImageInsert
   */
  public function createProductImageRecord(Iterator $iterator)
  {
    return new ProductImageInsert($iterator);
  }

  public function deleteImage(Iterator $imageRuleIterator)
  {
    return new CreateImage($this->imageMaker, $imageRuleIterator);
  }
}