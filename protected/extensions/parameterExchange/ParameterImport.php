<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange;

use argilla\ext\catalogExchange\data\IDataManager;
use argilla\ext\catalogExchange\writer\IWriterManager;
use argilla\ext\catalogExchange\writer\WriterManager;
use argilla\ext\parameterExchange\data\ParameterHandler;
use argilla\ext\parameterExchange\dto\JsonDto;
use argilla\ext\reader\Bundle;
use argilla\ext\reader\CallableClass;
use argilla\ext\reader\IReader;
use argilla\ext\reader\ReaderWithBuffer;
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

    $dataManager = new \argilla\ext\catalogExchange\data\DataManager();
    $dataManager->addHandler(new ParameterHandler());

    $writerManger = new WriterManager();

    $this->bind($writerManger, $reader, $dataManager);

    $reader->run();
  }

  private function bind(IWriterManager $writerManager, IReader $reader, IDataManager $dataManager)
  {
    $callable = new CallableClass();
    $callable->setCallable(function(Bundle $bundle) use ($dataManager, $writerManager) {
      // Всременное решение поку не колучим актуальные данные по импорту
      $this->replaceRealProductIdByArticul($bundle);

      $writerActions = $dataManager->createWriterActions($bundle);
      $writerManager->executeWriterActions($writerActions);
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