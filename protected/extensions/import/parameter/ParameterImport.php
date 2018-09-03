<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\import\parameter;

use argilla\import\component\data\IDataManager;
use argilla\core\command\CommandManager;
use argilla\import\parameter\handler\ParameterHandler;
use argilla\import\parameter\dto\JsonDto;
use argilla\core\reader\Bundle;
use argilla\core\reader\CallableClass;
use argilla\core\reader\IReader;
use argilla\core\reader\ReaderWithBuffer;
use argilla\import\twoWayAssociation\handler\TwoWayAssociationHandler;
use Yii, ImportHelper;

Yii::import('frontend.share.helpers.ImportHelper');

class ParameterImport
{
  public function run()
  {
    $files = $this->extractFiles();

    foreach($files as $file)
    {
      $this->importFile($file);
    }
  }

  private function extractFiles()
  {
    return ImportHelper::getFiles('f/exchange_1c/catalog/import_parameters/temp', ['json']);
  }

  private function importFile($file)
  {
    $jsonIterator = new JsonFileIterator();
    $reader = new ReaderWithBuffer(100);
    $reader->setIterator($jsonIterator->createIterator($file));

    $dataManager = new \argilla\import\component\data\DataManager();
    $dataManager->addHandler(new ParameterHandler());
    $dataManager->addHandler(new TwoWayAssociationHandler());
    $this->bind($reader, $dataManager);

    $reader->run();
  }

  private function bind(IReader $reader, IDataManager $dataManager)
  {
    $callable = new CallableClass();
    $callable->setCallable(function(Bundle $bundle) use ($dataManager) {
      // Временное решение, пока не получим актуальные данные по импорту
      //$this->replaceRealProductIdByArticul($bundle);
      $commandManager = new CommandManager();
      $commandList = $dataManager->createCommandList($bundle);
      $commandManager->setCommandList($commandList);
      $commandManager->run();
    });
    $reader->setOnReadCallback($callable);
  }

  private function replaceRealProductIdByArticul(Bundle $bundle)
  {
    $articulList = [];

    /**
     * @var JsonDto $item
     */
    foreach($bundle->getItems() as $item)
    {
      $articulList[$item->oboima->code] = $item->oboima->code;
    }

    \Yii::import('frontend.share.components.dao.DaoProduct');
    $productDao = new \DaoProduct();
    $data = \Arr::indexBy($productDao->getProductsByAttributes(['articul' => $articulList]), 'articul', \Arr::REPLACE_INDEX_TYPE);

    foreach($bundle->getItems() as $item)
    {
      if( !($product = \Arr::get($data, $item->oboima->code) )  )
        continue;

      $item->oboima->code = strval($product['id']);
      $item->merged->oboima_id = intval($product['id']);
    }
  }
}