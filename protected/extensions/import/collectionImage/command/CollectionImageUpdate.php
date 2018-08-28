<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\collectionImage\command;

use argilla\core\command\ICommand;
use argilla\core\command\AbstractDependedCommand;
use argilla\import\component\IRepository;
use Iterator;

class CollectionImageUpdate extends AbstractDependedCommand implements ICommand
{
  /**
   * @var IRepository
   */
  private $repository;

  /**
   * @var Iterator
   */
  private $imageList;

  public function __construct(IRepository $repository, Iterator $imageList)
  {
    $this->repository = $repository;
    $this->imageList = $imageList;
  }

  public function execute()
  {
    $this->repository->updatePart($this->imageList);
  }
}