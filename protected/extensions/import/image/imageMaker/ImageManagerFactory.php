<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\imageMaker;

use Intervention\Image\ImageManager;

class ImageManagerFactory
{
  /**
   * @return ImageManager
   */
  public static function createImageManager()
  {
    $imageManager = new ImageManager();
    if( extension_loaded('imagick') )
    {
      $imageManager->configure(['driver' => 'imagick']);
    }
    else
    {
      $imageManager->configure(['driver' => 'gd']);
    }

    return $imageManager;
  }
}