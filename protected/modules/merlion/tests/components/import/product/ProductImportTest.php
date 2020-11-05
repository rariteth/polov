<?php

namespace argilla\modules\merlion\tests\components\import\product;

use argilla\modules\merlion\components\import\product\ProductImport;
use PHPUnit\Framework\TestCase;

class ProductImportTest extends TestCase
{
  public function testRun()
  {
    $productImport = new ProductImport();
    $productImport->run();
  }
}
