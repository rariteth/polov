<?php

namespace argilla\core\lastModify;

interface LastModifyStorageInterface
{
  public function __construct($name);

  public function getDateTime(): \DateTime;

  public function update();
}