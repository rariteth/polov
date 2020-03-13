<?php
namespace argilla\modules\import;

interface ImportComponentInterface
{
  public function __construct(ImportMediatorInterface $mediator);

  public function getData(array $data);
}