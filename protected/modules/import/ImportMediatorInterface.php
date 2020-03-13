<?php


namespace argilla\modules\import;


interface ImportMediatorInterface
{
  public function sendData(ImportComponentInterface $component, array $data): void;
}