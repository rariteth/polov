<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\product;

use argilla\import\component\data\DataManager;
use argilla\import\component\data\IDataManager;
use argilla\import\HeaderFilter;
use argilla\import\product\handler\ProductHandler;
use argilla\import\product\handler\StructureHandler;
use argilla\core\command\CommandManager;
use argilla\core\csv\CsvConfig;
use argilla\core\csv\CsvStreamIterator;
use argilla\core\reader\Bundle;
use argilla\core\reader\IReader;
use argilla\core\reader\CallableClass;
use argilla\core\reader\ReaderWithBuffer;

class ProductImport
{
  /**
   * @throws \Exception
   */
  public function run()
  {
    $this->readFile(\GlobalConfig::instance()->rootPath.'/f/exchange_1c/catalog/import_products/artikul.csv');
    //$this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/simple.csv');
    //$this->readFile(\GlobalConfig::instance()->rootPath.'/f/import/category.csv');
  }

  /**
   * @param $filePath
   *
   * @throws \Exception
   */
  protected function readFile($filePath)
  {
    $csvConfig = new CsvConfig();
    $csvConfig->setDelimiter(';');
    $csvConfig->setFilePath($filePath);
    $csvConfig->setEnclosure('"');

    $iterator = new CsvStreamIterator($csvConfig);

    //$reader = new Reader();
    $reader = new ReaderWithBuffer(500);
    $reader->setIterator($iterator);

    $dataManager = new DataManager();
    $dataManager->addFilter(new HeaderFilter());
    $dataManager->addHandler(new ProductHandler());
    $dataManager->addHandler(new StructureHandler());

    $this->bind($dataManager, $reader);
    $reader->run();
  }

  protected function bind(IDataManager $dataManager, IReader $reader)
  {
    $readerCallable = new CallableClass();
    $readerCallable->setCallable(
      function (Bundle $bundle) use ($dataManager) {
        $commandManager = new CommandManager();
        $commandList = $dataManager->createCommandList($bundle);
        $commandManager->setCommandList($commandList);
        $commandManager->run();
      }
    );

    $reader->setOnReadCallback($readerCallable);
  }
}
