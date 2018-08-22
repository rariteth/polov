<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\product\command;

use argilla\import\component\IRepository;
use argilla\core\command\ICommand;
use argilla\core\command\AbstractCommand;
use Iterator;

class UpdateRecord extends AbstractCommand implements ICommand
{
  /**
   * @var IRepository
   */
  private $repository;

  private $iterator;

  public function __construct(IRepository $repository, Iterator $iterator)
  {
    $this->repository = $repository;
    $this->iterator = $iterator;
  }

  public function execute()
  {
    $this->repository->updatePart($this->iterator);
  }
}