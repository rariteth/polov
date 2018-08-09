<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\image\command;

use argilla\core\command\ICommand;
use argilla\import\image\repository\ProductImageRepository;
use argilla\core\command\AbstractCommand;

class ProductImageInsert extends AbstractCommand implements ICommand
{
  private $repository;

  private $productImageList;

  public function __construct($productImageList)
  {
    $this->repository = new ProductImageRepository();
    $this->productImageList = $productImageList;
  }

  public function execute()
  {
    $this->repository->insert($this->productImageList);
  }
}