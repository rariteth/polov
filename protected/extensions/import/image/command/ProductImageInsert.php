<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\core\command\ICommand;
use argilla\import\component\IRepository;
use argilla\core\command\AbstractDependedCommand;
use Iterator;

class ProductImageInsert extends AbstractDependedCommand implements ICommand
{
  /**
   * @var IRepository
   */
  private $repository;

  /**
   * @var Iterator
   */
  private $productImageList;

  public function __construct(IRepository $repository, Iterator $productImageList)
  {
    $this->repository = $repository;
    $this->productImageList = $productImageList;
  }

  public function execute()
  {
    $this->repository->insertPart($this->productImageList);
  }
}