<?php
namespace argilla\core\arr;

interface ArraySortInterface
{
  public function sort(array &$array): void;
}