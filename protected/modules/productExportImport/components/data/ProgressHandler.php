<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\core\process\ProgressProcess;
use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\entity\RowsList;

class ProgressHandler
{
  protected $process;

  public function __construct($countLines)
  {
    $this->process = ProgressProcess::getInstance('import_from_csv_progress');
    $this->process->setProgressMaxValue($countLines);
    $this->process->setFlushSize(100);
  }

  public function start()
  {
    $this->process->start();
  }

  public function handle(Row $row)
  {
    $this->process->increaseProgress();
  }

  public function flush(RowsList $dataList)
  {
  }

  public function end()
  {
    $this->process->finish();
  }
}