<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\csv\CsvStreamIterator;
use argilla\modules\productExportImport\components\data\SectionHandler;
use argilla\modules\productExportImport\components\DataManager;
use argilla\modules\productExportImport\repositories\AssignmentRepository;
use argilla\modules\productExportImport\repositories\ParameterRepository;
use argilla\modules\productExportImport\repositories\ProductRepository;
use argilla\modules\productExportImport\repositories\StructureRepository;


class ImportService extends AbstractService
{
  public function import()
  {
    $iterator = new CsvStreamIterator($this->getCsvConfig());
    $dataManager = new DataManager($this->columnConfig);
    $dataManager->setFlushSize(100);
    $dataManager->addHandler(new SectionHandler(StructureRepository::getInstance()));
    $dataManager->addHandler(new SectionHandler(new ProductRepository()));
    $dataManager->addHandler(new SectionHandler(new AssignmentRepository));
    $dataManager->addHandler(new SectionHandler(new ParameterRepository));
    $dataManager->process($iterator);
  }
}