<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\core\command\AbstractDependedCommand;
use argilla\core\command\ICommand;
use argilla\import\image\imageMaker\IImageMaker;
use Iterator;

class CreateImage extends AbstractDependedCommand implements ICommand
{
  /**
   * @var Iterator
   */
  private $rules;

  /**
   * @var IImageMaker
   */
  private $imageMaker;

  /**
   * CreateImage constructor.
   *
   * @param IImageMaker $imageMaker
   * @param Iterator $rules
   */
  public function __construct(IImageMaker $imageMaker, Iterator $rules)
  {
    $this->rules = $rules;
    $this->imageMaker = $imageMaker;
  }

  public function execute()
  {
    foreach($this->rules as $rule)
    {
      $this->imageMaker->make($rule);
    }
    //$this->image->createImage();
  }

  public function getPosition()
  {
    // TODO: Implement getPosition() method.
  }

  public function setPosition($position)
  {
    // TODO: Implement setPosition() method.
  }
}