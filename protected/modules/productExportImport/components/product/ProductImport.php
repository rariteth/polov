<?php

namespace argilla\modules\productExportImport\components\product;

use argilla\import\component\data\IDataManager;
use argilla\import\HeaderFilter;
use argilla\import\product\handler\StructureHandler;
use argilla\core\command\CommandManager;
use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\core\reader\Bundle;
use argilla\core\reader\IReader;
use argilla\core\reader\CallableClass;
use argilla\core\reader\ReaderWithBuffer;
use argilla\modules\productExportImport\components\DataManager;

class ProductImport
{
  /**
   * @throws \Exception
   */
  public function run($config)
  {
    $this->readFile($config);
  }

  /**
   * @param $filePath
   *
   * @throws \Exception
   */
  protected function readFile($csvConfig)
  {
    $iterator = new CsvStreamIterator($csvConfig);

    $header = $iterator->current();

    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new ProductHandler());
    //$dataManager->addHandler(new StructureHandler());
    $dataManager->process($iterator);
  }

}
