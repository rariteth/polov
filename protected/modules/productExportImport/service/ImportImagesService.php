<?php

namespace argilla\modules\productExportImport\service;

use argilla\core\process\Process;
use argilla\modules\imageImportByDirTree\components\Import;
use argilla\modules\imageImportByDirTree\components\ImportConfig;
use FilesystemIterator;
use ImportHelper;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Yii;

class ImportImagesService extends AbstractService
{
  protected $workPath;

  /**
   * @var Process
   */
  protected $process;

  public function import(Process $process = null)
  {
    $this->process = $process;
    $this->runImport();
  }

  /**
   * @param mixed $workPath
   */
  public function setWorkPath($workPath): void
  {
    $this->workPath = $workPath;
  }

  protected function runImport()
  {
    $this->process->setTextStatus('Распаковка');
    ImportHelper::unzip($this->getImportFilePath(), $this->getFullPath($this->workPath));

    $importConfig = new ImportConfig();
    $importConfig->dirForScan = $this->workPath;
    $import = new Import($importConfig);
    $this->process->setTextStatus('Импорт изображений');
    $import->run();
    $this->process->setTextStatus('Очистка');
    $this->clearWorkDir();
    $this->setXmlFlag();
  }

  protected function clearWorkDir()
  {
    $dir = $this->getFullPath($this->workPath);
    ImportHelper::clearDir($dir);
  }

  protected function setXmlFlag()
  {
    $criteria = new \CDbCriteria();
    $criteria->compare('xml', 0);
    $criteria->compare('type', 'main');
    Yii::app()->db->commandBuilder->createUpdateCommand('{{product_img}}', ['xml' => 1], $criteria)->execute();
  }
}