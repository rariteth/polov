<?php

namespace argilla\modules\productExportImport\components;

use argilla\modules\productExportImport\entity\Row;
use argilla\modules\productExportImport\entity\RowsList;

class DataManager
{
  protected $handlers = [];

  protected $flushSize = 100;

  protected $counter;

  /** @var RowsList */
  protected $rowsList;

  protected $columnConfig;

  public function __construct(ColumnConfig $columnConfig)
  {
    $this->columnConfig = $columnConfig;
  }

  /**
   * @param int $flushSize
   *
   * @return DataManager
   */
  public function setFlushSize(int $flushSize): DataManager
  {
    $this->flushSize = $flushSize;

    return $this;
  }

  public function addHandler($handler)
  {
    $this->handlers[] = $handler;
  }
    
  public function getCountByCriteria($iterator,$only='product')
  {

    $count=0;
    $productIdIndex=NULL;
      
    foreach($iterator as $index => $row)
    {
        
      if(!is_array($row))
        continue;

       if($index == 0) {
          
         $headerConfig=new HeaderConfig($this->columnConfig, $row);

         $productIdCol=$headerConfig->getHeaderItemByName('product_id');

         if($productIdCol && $productIdCol->getTable()=='product_offer') $productIdIndex=$productIdCol->getColumnIndex();
          
         continue;
      }
        
      //структура вар 1  
      if(is_null($productIdIndex)) {
          
          if($only=='product') $count++;
          
          else continue;
          
      //структура вар 2  
      } else {
          if($only=='product' && empty($row[$productIdIndex])) $count++;
          if($only!='product' && !empty($row[$productIdIndex])) $count++;
      }
        
    }
    return $count;
  }
    
    
    

  public function process($iterator,$only='product')
  {
    $this->setStart();
      
    $productIdIndex=NULL;

    foreach($iterator as $index => $row)
    {
        
      if(!is_array($row))
        continue;

      if($index == 0) {
          
         $headerConfig=new HeaderConfig($this->columnConfig, $row);
          
         $this->rowsList->setHeaderConfig($headerConfig);
          
         $productIdCol=$headerConfig->getHeaderItemByName('product_id');

         if($productIdCol && $productIdCol->getTable()=='product_offer') $productIdIndex=$productIdCol->getColumnIndex();
          
         continue;
      }
        
      //структура вар 1  
      if(is_null($productIdIndex)) {
          
          if($only=='product') $count++;
          
          else continue;
          
      //структура вар 2  
      } else {
          //кроме предложений 
          if($only=='product' && !empty($row[$productIdIndex])) continue;
          //кроме продуктов 
          if($only!='product' && empty($row[$productIdIndex])) continue;
      }

      $this->setDataRow($row, $index);
      $this->setFlush();
    }
    $this->setEnd();
  }
   
  protected function setStart()
  {
    $this->rowsList = new RowsList();

    foreach($this->handlers as $handler)
    {
      $handler->start();
    }
  }

  protected function setDataRow($rowData, $index)
  {
    $row = new Row($index, $this->rowsList);

    foreach($rowData as $columnIndex => $cellValue)
    {
      $row->createCell($cellValue, $columnIndex);
    }
    foreach($this->handlers as $handler)
    {
      $handler->handle($row);
    }

    $this->rowsList->add($row);
  }

  protected function setEnd()
  {
    $this->setFlush(true);
    foreach($this->handlers as $handler)
    {
      $handler->end();
    }
    $this->rowsList->clear();
  }

  protected function setFlush($end = false)
  {
    $this->counter++;
    if( $this->counter == $this->flushSize || $end)
    {
      foreach($this->handlers as $handler)
      {
        $handler->flush($this->rowsList);
      }
      $this->rowsList->clear();
      $this->counter = 0;
      return;
    }
  }
}