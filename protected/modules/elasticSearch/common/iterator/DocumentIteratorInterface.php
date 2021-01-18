<?php

namespace argilla\elasticSearch\common\iterator;

interface DocumentIteratorInterface extends \Countable
{
  public function count(): int;
}