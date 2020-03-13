<?php
namespace argilla\filter\components\interfaces;

use argilla\filter\components\Filter;

interface FilterMiddleWareInterface
{
  public function run(Filter $filter);
}