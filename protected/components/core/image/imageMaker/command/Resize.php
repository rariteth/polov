<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\core\image\imageMaker\command;

use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
use argilla\core\image\imageMaker\component\IImageProperty;
use argilla\core\image\imageMaker\component\ImagePropertyTrait;
use Intervention\Image\ImageManager;

class Resize extends AbstractCommand implements ICommand, IImageProperty
{
  use ImagePropertyTrait;

  private $imageManager;

  public function __construct(ImageManager $imageManager)
  {
    $this->imageManager = $imageManager;
  }

  public function execute()
  {
    $info = getimagesize($this->getSourceFilePath());
    $baseWidth = $info[0];
    $baseHeight = $info[1];

    if( $baseWidth > $baseHeight )
    {
      $width = $baseWidth > $this->getWidth() ? $this->getWidth() : $baseWidth;
      $height = $baseWidth > $this->getWidth() ? null : $baseHeight;

    }
    else
    {
      $width = $baseWidth > $this->getHeight() ? null : $baseWidth;
      $height = $baseHeight > $this->getHeight() ? $this->getHeight() : $baseHeight;
    }

    $image = $this->imageManager->make($this->getSourceFilePath());

    $isWebp = false;
    $ext = pathinfo($this->getSourceFilePath(), PATHINFO_EXTENSION);

    if(strtolower($ext) == 'webp') {
      $isWebp = true;
    }elseif (!$ext && function_exists('mime_content_type')) {
        $mime = mime_content_type($this->getSourceFilePath());

        $isWebp = $mime == 'image/webp';
    }

    if($isWebp) {
        $image->encode('webp', 100);
    }

    $image = $image->resize($width, $height, function ($constraint) {
      $constraint->aspectRatio();
    });

    $image->save($this->getOutputFilePath(), $this->getQuality());
  }
}