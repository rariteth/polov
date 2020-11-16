<?php

namespace argilla\core\grid;

use argilla\core\buffer\Buffer;
use argilla\core\csv\CsvBuilder;
use argilla\core\csv\CsvConfig;
use argilla\core\process\ProgressdoProcess;
use argilla\core\process\ProgressProcess;
use argilla\core\process\widget\ProgressProcessWidget;
use BButtonColumn;
use CDataColumn;
use GlobalConfig;
use argilla\core\grid\components\ImportData;
use Yii;

trait ImportGridTrait
{
  /**
   * @var Buffer
   */
  protected $rowDataBuffer;

  public $header = true;

  public $bufferSize = 1000;

  protected $saveToFile = false;

  protected $pageSize = 2;

  protected $importFilePath;

  public function saveToFile($saveToFile)
  {
    $this->saveToFile = $saveToFile;
  }

  public function setImportFilePath($importFilePath)
  {
    $this->importFilePath = $importFilePath;
  }

  public function getImportFilePath()
  {
    if( is_null($this->importFilePath) )
      $this->importFilePath = GlobalConfig::instance()->rootPath.'/f/csv/'.\Yii::app()->controller->getId().'.csv';

    return $this->importFilePath;
  }

  public function getImportFileLink()
  {
    if( !file_exists($this->getImportFilePath()) || empty(filesize($this->getImportFilePath())) )
      return null;

    return strtr($this->getImportFilePath(), [GlobalConfig::instance()->rootPath => '']);
  }

  public function run()
  {
    if( $this->saveToFile )
    {
      $csvBuilder = new CsvBuilder(
        (new CsvConfig())
          ->setFilePath($this->getImportFilePath())
          ->setDelimiter(";")
      );
      $csvBuilder->create();

      $this->rowDataBuffer = new Buffer($this->bufferSize);
      $this->rowDataBuffer->setOnFullEventHandler(function ($data) use ($csvBuilder) {
        $csvBuilder->writePartData($data);
      });

      ob_start();
    }

    parent::run();

    if( $this->saveToFile )
    {
      $this->rowDataBuffer->raiseEventOnFull();
      ob_clean();
    }
  }

  public function renderTableRow($row)
  {
    if( !$this->saveToFile )
      parent::renderTableRow($row);
  }

  public function renderTableBody()
  {
    if( !$this->saveToFile )
    {
      parent::renderTableBody();

      return;
    }

    $this->setHeaderData();
    $this->setItemsData();
  }

  public function renderButtons()
  {
    parent::renderButtons();

    if( !Yii::app()->controller->popup)
      $this->renderImportButtons();
  }

  protected function renderImportButtons()
  {
    $urlCreate = Yii::app()->controller->createUrl('createImportFile', $_GET);
    $urlDownload = Yii::app()->controller->createUrl('downloadImportFile');

    echo '<div class="js-import-button-block text-right">';
    echo '<a class="btn-flat btn btn-primary" rel="tooltip" data-original-title="Сохранить в файл" href="'.$urlCreate.'"><span class="fa fa-save"></span></a>&nbsp;';
    if( $fileLink = $this->getImportFileLink() )
      echo '<a class="btn btn-flat btn-primary" rel="tooltip" data-original-title="Скачать файл" href="'.$urlDownload.'"><span class="fa fa-download">'.date("H:i:s", filemtime($this->getImportFilePath())).'</span></a>&nbsp;';
    echo '</div>';

    $this->widget(\argilla\core\process\widget\ProgressProcessWidget::class, [
      'processName' => $this->getProcessName(),
      'dependedBlockCssClass' => 'js-import-button-block',
      'htmlOptions' => ['class' => 'text-right']
    ]);
  }

  protected function setHeaderData()
  {
    if( !$this->header )
      return;

    $header = array_map(function ($item) {
        return $item->header;
        //return $item->name;
    }, $this->getImportColumns());

    $this->rowDataBuffer->add($header);
  }

  protected function setItemsData()
  {
    foreach($this->dataIterator() as $row => $rowData)
    {
      if( !empty($rowData) )
        $this->rowDataBuffer->add($rowData);
    }
  }

  protected function getImportColumns(): array
  {
    $columns = $this->columns;

    foreach($columns as $key => $column)
    {
      if( ($column instanceof BButtonColumn) )
        unset($columns[$key]);

      if( isset($column->hideColumn) && $column->hideColumn )
        unset($columns[$key]);
    }

    return $columns;
  }

  private function dataIterator()
  {
    /** @var \CDataProvider $dataProvider */
    $dataProvider = $this->dataProvider;

    $dataProvider->pagination->setPageSize($this->pageSize);
    $maxItemsCount = $dataProvider->getTotalItemCount();
    if( $maxItemsCount > 0 )
    {
      $process = ProgressProcess::getInstance($this->getProcessName());
      $process->setProgressMaxValue($maxItemsCount);
      $process->start();

      $maxPagesCount = ceil($maxItemsCount / $dataProvider->pagination->getPageSize());
      for($page = 0; $page < $maxPagesCount; $page++)
      {
        $dataProvider->pagination->setCurrentPage($page);
        foreach($dataProvider->getData(true) as $row => $data)
        {
          $rowData = [];

          foreach($this->getImportColumns() as $column)
          {
            if( !($column instanceof CDataColumn) )
              continue;

            $importData = new ImportData($column);
            $rowData[] = $importData->getImportData($row);
          }

          $process->increaseProgress();

          yield $rowData;
        }
      }

      $process->finish();
    }
  }

  private function getProcessName()
  {
    return strtr($this->getImportFilePath(), [GlobalConfig::instance()->rootPath => '', '/' => '_']);
  }
}