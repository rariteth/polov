<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\command;

use argilla\catalog\dto\ParameterName;
use argilla\ext\command\ICommand;
use argilla\ext\command\AbstractCommand;
use argilla\ext\parameterExchange\repository\ProductParameterRepository;
use Iterator;

class InsertParameterName extends AbstractCommand implements ICommand
{
  private $repository;

  private $iterator;

  public function __construct(ProductParameterRepository $repository, Iterator $iterator)
  {
    $this->repository = $repository;
    $this->iterator = $iterator;
  }

  /**
   * @throws \CDbException
   */
  public function execute()
  {
    foreach($this->iterator as $parameterName)
    {
      /** @var ParameterName $parameterName*/
      $this->repository->insertParameterName($parameterName);
    }
  }
}