<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvStreamIterator;
use argilla\core\db\Transaction;
use argilla\core\logger\ILogger;
use argilla\core\logger\Logger;
use argilla\core\process\Process;
use argilla\modules\productExportImport\components\data\ProgressHandler;
use argilla\modules\productExportImport\components\data\SectionHandler;
use argilla\modules\productExportImport\components\DataManager;
use argilla\modules\productExportImport\repositories\AssignmentRepository;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use argilla\modules\productExportImport\repositories\ParameterOfferRepository;
use argilla\modules\productExportImport\repositories\ProductImageRepository;
use argilla\modules\productExportImport\repositories\ProductRepository;
use argilla\modules\productExportImport\repositories\OfferRepository;
use argilla\modules\productExportImport\repositories\StructureRepository;
use argilla\modules\productExportImport\repositories\SectionRepository;
use Yii;


class ImportService extends AbstractService
{
  public function import()
  {
    //$this->runImport();

    $this->importWithDependency();
      
  }

  public function importWithDependency(Process $process = null)
  {
      
    $logger = new Logger('import_from_csv.log');
      
    $logger->log('Старт');
    $logger->flush();

    try
    {
        $process->setTextStatus('Обработка продуктов');
        $logger->log('Обработка продуктов');
        $logger->flush();

        $this->runImportProduct($process,$logger);
        
        $process->setTextStatus('Обработка предложений');
        $logger->log('Обработка предложений');
        $logger->flush();

        $this->runImportOffer($process,$logger);
    }
    catch(\Throwable $throwable)
    {
      $message = $throwable->getMessage().PHP_EOL;
      $message .= 'Файл: '.$throwable->getFile().PHP_EOL;
      $message .= 'Строка: '.$throwable->getLine();

      $logger->error($message);
    }

    $logger->log('Импорт завершен');
    $logger->flush();

    //return;

    if($process)
      $process->setTextStatus('Назначаем товарам главую картинку, если её нет');

      $logger->log('Назначение товарам главой картинки, если её нет');
      $logger->flush();

      Yii::app()->getCommandRunner()->run(['bin/yiic', 'image', 'fixMissingMainImage']);

    if($process)
      $process->setTextStatus('Создание превью новых изображений');

      $logger->log('Создание превью новых изображений');
      $logger->flush();

      Yii::app()->getCommandRunner()->run(['bin/yiic', 'image', 'resizeMissingProductImages']);

      
    if($process)
      $process->setTextStatus('Генерация торговых предложений');
    
    $logger->log('Генерация торговых предложений');
    $logger->flush();
    Yii::app()->getCommandRunner()->run(['bin/yiic', 'generateOffers', 'generateForAllProducts']);


    if($process)
        $process->setTextStatus('Обновление скидок');
    $logger->log('Обновление скидок');
    $logger->flush();

    Yii::app()->getCommandRunner()->run(['bin/yiic', 'discount']);


    if($process)
        $process->setTextStatus('Обновление цен');

    $logger->log('Обновление цен');
    $logger->flush();

    Yii::app()->getCommandRunner()->run(['bin/yiic', 'updatecurrency']);

    $logger->log('Обновление цен завершено');
    $logger->flush();

    //Yii::app()->getCommandRunner()->run(['bin/yiic', 'product', 'updateProducts']); уже вызывается по событию в updatecurrency
  }
    
    
  protected function runImportProduct(Process $process,ILogger $logger=null)
  {
    $this->columnConfig->validateUniqueFields();
    $iterator = new CsvStreamIterator($this->getCsvConfig());
      
    $dataManager = new DataManager($this->columnConfig);
    $count=$dataManager->getCountByCriteria(new CsvStreamIterator($this->getCsvConfig()),'product');
    if(!$count){
        $process->setTextStatus('Продуктов не найдено');
        $logger->log('Продуктов не найдено');
        $logger->flush();
        return;
    }
    $dataManager->setFlushSize(300);
    $dataManager->addHandler(new ProgressHandler($count));
    $dataManager->addHandler(new SectionHandler(StructureRepository::getInstance()));
    $dataManager->addHandler(new SectionHandler(new ProductRepository()));
    $dataManager->addHandler(new SectionHandler(new AssignmentRepository));
    $dataManager->addHandler(new SectionHandler(new ParameterRepository));
    $dataManager->addHandler(new SectionHandler(new ProductImageRepository()));
    $transaction = new Transaction();
    try
    {
      $dataManager->process($iterator,'product');
      $transaction->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      //var_dump($throwable);
      $transaction->rollbackTransaction();
      if($logger)
        $logger->error($throwable->getMessage());
      throw $throwable;
    }
  }
    
    
  protected function runImportOffer(Process $process,ILogger $logger=null)
  {
    $this->columnConfigOffer->validateUniqueFields();
    $iterator = new CsvStreamIterator($this->getCsvConfig());
    $dataManager = new DataManager($this->columnConfigOffer);
    $count=$dataManager->getCountByCriteria(new CsvStreamIterator($this->getCsvConfig()),'offer');
    if(!$count){
        $process->setTextStatus('Предложений продуктов не найдено');
        $logger->log('Предложений продуктов не найдено');
        $logger->flush();
        return;
    }
    $dataManager->setFlushSize(300);
    $dataManager->addHandler(new ProgressHandler($count));
    //$dataManager->addHandler(new SectionHandler(StructureRepository::getInstance()));
    $dataManager->addHandler(new SectionHandler(new OfferRepository()));
    $dataManager->addHandler(new SectionHandler(new ParameterOfferRepository));
    $transaction = new Transaction();
    try
    {
      $dataManager->process($iterator,'offer');
      $transaction->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      //var_dump($throwable);
      $transaction->rollbackTransaction();
      if($logger)
        $logger->error($throwable->getMessage());
      throw $throwable;
    }
  }
    
  public function runImportSections(Process $process)
  {
    $logger = new Logger('import_from_csv.log');
      
    $this->columnConfigOffer->validateUniqueFields();
    $iterator = new CsvStreamIterator($this->getCsvConfig());
    $dataManager = new DataManager($this->columnConfig);
    $count=$dataManager->getCountByCriteria(new CsvStreamIterator($this->getCsvConfig()),'product');
    if(!$count){
        $process->setTextStatus('Продуктов не найдено');
        $logger->log('Продуктов не найдено');
        $logger->flush();
        return;
    }
    $dataManager->setFlushSize(300);
    $dataManager->addHandler(new ProgressHandler($count,'import_sections_from_csv_progress'));
    $dataManager->addHandler(new SectionHandler(SectionRepository::getInstance()));
    $transaction = new Transaction();
    try
    {
      $logger->log('Старт (пере)привязки разделов');
      $logger->flush();
        
      $dataManager->process($iterator,'product');
      $transaction->commitTransaction();
        
      $logger->log('(Пере)Привязка разделов завершена');
      $logger->flush();
    }
    catch(\Throwable $throwable)
    {
      //var_dump($throwable);
      $transaction->rollbackTransaction();
      if($logger)
        $logger->error($throwable->getMessage());
      throw $throwable;
    }
  }
    
}