<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\parameter\command;

use argilla\catalog\dto\ParameterVariant;
use argilla\core\command\AbstractCommand;
use argilla\core\command\ICommand;
use argilla\import\parameter\repository\ProductParameterRepository;
use argilla\catalog\dto\Parameter;
use Iterator;

class InsertParameterVariant extends AbstractCommand implements ICommand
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
    foreach($this->iterator as $parameterVariant)
    {
      /** @var ParameterVariant $parameterVariant */
      $this->repository->insertParameterVariant($parameterVariant);
    }
  }
}