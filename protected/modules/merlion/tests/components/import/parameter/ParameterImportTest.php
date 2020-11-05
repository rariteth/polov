<?php

namespace argilla\modules\merlion\tests\components\import\parameter;

use argilla\modules\merlion\components\import\parameter\ParameterImport;
use PHPUnit\Framework\TestCase;

class ParameterImportTest extends TestCase
{
  public function testRun()
  {
    $import = new ParameterImport();
    $import->run();
  }
}
