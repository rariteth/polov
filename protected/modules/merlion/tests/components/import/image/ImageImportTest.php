<?php

namespace argilla\modules\merlion\tests\components\import\image;

use argilla\modules\merlion\components\import\image\ImageImport;
use PHPUnit\Framework\TestCase;

class ImageImportTest extends TestCase
{

  public function testRun()
  {
    $imageImport = new ImageImport();
    $imageImport->run();
  }
}
