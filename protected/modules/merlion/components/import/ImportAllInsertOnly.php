<?php
namespace argilla\modules\merlion\components\import;

use argilla\core\logger\Logger;
use argilla\core\process\Process;
use argilla\modules\import\DataWriter;
use argilla\modules\import\ImportMediator;
use argilla\modules\merlion\components\imageLoader\ImageLoader;
use argilla\modules\merlion\components\import\dumpAndPrice\PriceImport;
use argilla\modules\merlion\components\import\image\ImageImport;
use argilla\modules\merlion\components\import\parameter\ParameterImport;
use argilla\modules\merlion\components\import\product\ProductDataConverter;
use argilla\modules\merlion\components\import\product\ProductImport;
use argilla\modules\merlion\components\import\product\ProductSource;
use argilla\modules\merlion\components\MerlionApiFactory;
use argilla\modules\merlion\components\MerlionDataLoader;
use argilla\modules\sberbankPayment\components\ApiFactory;

class ImportAllInsertOnly extends AbstractImport
{
  protected $structureCollator;
  /**
   * @param mixed $structureCollator
   *
   * @return ImportAllInsertOnly
   */
  public function setStructureCollator($structureCollator)
  {
    $this->structureCollator = $structureCollator;

    return $this;
  }

  public function run()
  {
    if( empty($this->categoryIdList) )
      return;

    $logger = new Logger('merlionImport.log');
    $logger->showOnScreen(false);
    $logger->log('Начало импорта');
    $logger->flush();

    $process = Process::getInstance('merlionImport');
    $process->start('Импорт какталога');

    try
    {
      $productImport = new ProductImport();
      $productImport->setCategoryIdList($this->categoryIdList);
      $productImport->setStructureCollator($this->structureCollator);
      $process->setTextStatus('Импорт продуктов');
      $logger->log('Импорт продуктов');
      $logger->flush();
      $productImport->run();

      $productIdList = $this->getNewMerlionProductIdList();

      if( !empty($productIdList) )
      {
        $paramImport = new ParameterImport();
        $paramImport->setProductIdList($productIdList);
        $process->setTextStatus('Импорт параметров');
        $logger->log('Импорт параметров');
        $logger->flush();
        $paramImport->run();
      }

      $imageLoader = new ImageLoader();
      $process->setTextStatus('Загрузка изображений');
      $logger->log('Загрузка изображений');
      $logger->flush();
      $imageLoader->loadImagesByCategoryList($this->categoryIdList);

      $import = new ImageImport();
      $import->setCategoryIdList($this->categoryIdList);
      $process->setTextStatus('Импорт изображений');
      $logger->log('Импорт изображений');
      $logger->flush();
      $import->run();
    }
    catch(\Throwable $throwable)
    {
      $logger->error($throwable->getMessage());
      $process->finish('Импорт завершен c ошибкой!!!');
    }

    $process->finish('Импорт завершен');
    $logger->log('Импорт завершен');
    $logger->flush();
  }

  protected function getNewMerlionProductIdList()
  {
    $merlionProductIdList = [];
    $dataLoader = new MerlionDataLoader();
    foreach($dataLoader->getProducts($this->categoryIdList) as $product)
    {
      $syncId = SyncIdConverter::getSyncId($product->getNo());
      $merlionProductIdList[$syncId] = $product->getNo();
    }

    $dao = new \DaoProduct();
    $products = $dao->getProductsByAttributes(['sync_id' => array_keys($merlionProductIdList)]);

    // отсеиваем существующие id
    foreach($products as $product)
    {
      //unset($merlionProductIdList[$product['sync_id']]);
    }

    return array_values($merlionProductIdList);
  }
}