<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\command;

use argilla\ext\imageExchange\action\Image;

class ImageCommandFactory
{
  private $image;

  public function __construct()
  {
    $this->image = new Image();
  }

  /**
   * @param \Iterator $imageRuleIterator
   *
   * @return CreateImage
   */
  public function createImage(\Iterator $imageRuleIterator)
  {
    return new CreateImage($this->image, $imageRuleIterator);
  }

  /**
   * @param $productItemsList
   *
   * @return ProductImageInsert
   */
  public function createProductImageRecord($productItemsList)
  {
    return new ProductImageInsert($productItemsList);
  }
}