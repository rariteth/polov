<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvStreamIterator;
use argilla\core\db\Transaction;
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
    $this->runImport();
    //$this->importWithDependency();
  }

  public function importWithDependency(Process $process = null)
  {
    $this->runImport();
    if($process)
      $process->setTextStatus('Гененация торговых предложений');
    Yii::app()->getCommandRunner()->run(['bin/yiic', 'generateOffers', 'generateForAllProducts']);
    if($process)
        $process->setTextStatus('Обновление скидок');
    Yii::app()->getCommandRunner()->run(['bin/yiic', 'discount']);
    if($process)
        $process->setTextStatus('Обновление цен');
    Yii::app()->getCommandRunner()->run(['bin/yiic', 'updatecurrency']);

    //Yii::app()->getCommandRunner()->run(['bin/yiic', 'product', 'updateProducts']); уже вызывается по событию в updatecurrency
  }

  protected function runImport()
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
    }
  }
}