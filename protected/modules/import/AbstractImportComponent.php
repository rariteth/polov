<?php
namespace argilla\modules\import;

abstract class AbstractImportComponent implements ImportComponentInterface
{
  protected $mediator;

  public function __construct(ImportMediatorInterface $mediator)
  {
    $this->mediator = $mediator;
    $this->init();
  }

  public function init(): void
  {

  }
}