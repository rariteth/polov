<?php

class BProductImportGrid extends BProductGridView
{
  protected $rowData;

  protected $rowDataList = [];

  public $render = true;

  public $header = true;

  public function run()
  {
    if( !$this->render )
      ob_start();

    parent::run();

    if( !$this->render )
      ob_clean();

  //  if( !$this->render )
      $this->saveCsv();
  }

  public function renderTableRow($row)
  {
    if( !empty($this->rowData) )
      $this->rowDataList[] = $this->rowData;

    $this->rowData = [];

    if( $this->render )
      parent::renderTableRow($row);
  }

  public function renderTableBody()
  {
    $this->rowDataList[] = array_map(function ($item) {
      if( !$item instanceof BButtonColumn )
        return $item->name;
    }, $this->columns);

    if( $this->render )
      parent::renderTableBody();
    else
    {
      foreach($this->dataProvider->getData() as $row => $data)
      {
        $this->renderTableRow($row);

        foreach($this->columns as $column)
          $this->renderDataCell($column, $row);
      }
    }

    if( !empty($this->rowData) )
      $this->rowDataList[] = $this->rowData;
  }

  public function renderButtons()
  {
    parent::renderButtons();
    echo '<a href="/f/csv/product.csv">[Скачать]</a>';
  }

  protected function renderDataCell($column, $row)
  {
    if( $column instanceof CDataColumn)
    {
      $importData = new ImportData($column);
      $this->rowData[] = $importData->getImportData($row);
    }

    if( $this->render)
      $column->renderDataCell($row);
  }

  protected function saveCsv()
  {
    $path = GlobalConfig::instance()->rootPath.'/f/csv';

    if( !file_exists($path) )
      \CFileHelper::createDirectory($path);

    $csvDelimiter = ";";
    $endLine = "\n";
    $file = $path.'/product.csv';

    $csv = array_map(function($item) use($csvDelimiter, $endLine) {
      return implode($csvDelimiter, $item).$endLine;
    }, $this->rowDataList);

   file_put_contents($file, $csv);
  }
}