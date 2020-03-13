<?php
namespace argilla\modules\merlion;

use argilla\catalog\dto\Product;

interface DtoProductFactoryInterface
{
  public function create($datum): Product;
}