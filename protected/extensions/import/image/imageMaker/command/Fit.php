<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\imageMaker\command;

use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
use argilla\import\image\imageMaker\component\IImageProperty;
use argilla\import\image\imageMaker\component\ImagePropertyTrait;
use Intervention\Image\ImageManager;

class Fit extends AbstractCommand implements ICommand, IImageProperty
{
  use ImagePropertyTrait;

  private $imageManager;


  public function __construct(ImageManager $imageManager)
  {
    $this->imageManager = $imageManager;
  }

  public function execute()
  {
    $image = $this->imageManager->make($this->getSourceFilePath())->fit($this->getWidth(), $this->getHeight());
    $image->save($this->getOutputFilePath(), $this->getQuality());
  }
}