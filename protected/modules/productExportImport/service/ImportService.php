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
use argilla\modules\productExportImport\repositories\ProductRepository;
use argilla\modules\productExportImport\repositories\StructureRepository;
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
      $this->runImport($logger);
    }
    catch(\Throwable $throwable)
    {
      $message = $throwable->getMessage().PHP_EOL;
      $message .= 'Файл: '.$throwable->getFile().PHP_EOL;
      $message .= 'Сторока: '.$throwable->getLine();

      $logger->error($message);
    }

    $logger->log('Импорт завершен');
    $logger->flush();

    if($process)
      $process->setTextStatus('Гененация торговых предложений');

    $logger->log('Гененация торговых предложений');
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

  protected function runImport(ILogger $logger=null)
  {
    $this->columnConfig->validateUniqueFields();
    $iterator = new CsvStreamIterator($this->getCsvConfig());
    $dataManager = new DataManager($this->columnConfig);
    $dataManager->setFlushSize(300);
    $dataManager->addHandler(new ProgressHandler($this->getCsvConfig()->countLineNotEmpty()));
    $dataManager->addHandler(new SectionHandler(StructureRepository::getInstance()));
    $dataManager->addHandler(new SectionHandler(new ProductRepository()));
    $dataManager->addHandler(new SectionHandler(new AssignmentRepository));
    $dataManager->addHandler(new SectionHandler(new ParameterRepository));
    $transaction = new Transaction();
    try
    {
      $dataManager->process($iterator);
      $transaction->commitTransaction();
    }
    catch(\Throwable $throwable)
    {
      $transaction->rollbackTransaction();
      if($logger)
        $logger->error($throwable->getMessage());
      throw $throwable;
    }
  }
}