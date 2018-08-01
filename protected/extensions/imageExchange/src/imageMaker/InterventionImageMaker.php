<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\imageExchange\imageMaker;

use argilla\ext\imageExchange\imageMaker\actions\Resize;
use Intervention\Image\ImageManager;

class InterventionImageMaker implements IImageMaker
{
  /**
   * @var ImageManager
   */
  private $imageManager;

  public function __construct()
  {
    $this->imageManager = new ImageManager();
    if( !extension_loaded('imagick') )
    {
      $this->imageManager->configure(['driver' => 'imagick']);
    }
    else
    {
      $this->imageManager->configure(['driver' => 'gd']);
    }
  }

  public function make(IImageMakerRule $rule)
  {
    foreach($rule->getActions() as $action)
    {
      $this->makeAction($action, $rule);
    }
  }

  private function makeAction($action, IImageMakerRule $rule)
  {
    if( $action instanceof Resize)
    {
      $this->resize($action, $rule);
    }
  }

  private function resize(Resize $resize, IImageMakerRule $rule)
  {
    $image = $this->imageManager->make($rule->getImageFile())->resize($resize->w, $resize->h);
    $image->save($rule->getOutputDir(), $rule->getQuality());
  }
}