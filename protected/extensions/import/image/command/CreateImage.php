<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\core\command\ICommand;
use argilla\import\image\action\Image;
use argilla\core\command\AbstractCommand;
use Iterator;

class CreateImage extends AbstractCommand implements ICommand
{
  private $image;

  /**
   * CreateImage constructor.
   *
   * @param Image $image
   * @param Iterator $rules
   */
  public function __construct(Image $image, Iterator $rules)
  {
    $this->image = $image;
  }

  public function execute()
  {
    $this->image->createImage();
  }
}