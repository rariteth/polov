<?php
namespace argilla\import\twoWayAssociation\command;

use argilla\core\command\AbstractCommand;
use argilla\core\command\ICommand;
use argilla\import\twoWayAssociation\repository\TwoWayAssociationRepository;

class TwoWayAssociate extends AbstractCommand implements ICommand
{
  private $repository;

  private $associationIdList;

  private $associationGroup;

  public function __construct(TwoWayAssociationRepository $repository ,$associationIdList, $associationGroup)
  {
    $this->repository = $repository;
    $this->associationIdList = $associationIdList;
    $this->associationGroup = $associationGroup;
  }

  public function execute()
  {
    $this->repository->associateList($this->associationIdList, $this->associationGroup);
  }
}