<?php
namespace argilla\core\arr;

interface ArrayFilterInterface
{
  public function filter(array &$array): void;
}