<?php

namespace argilla\core\grid\components;

use BEditColumn;
use BImageColumn;
use BPopupColumn;
use BProductAssignmentColumn;
use CDataColumn;
use JToggleColumn;
use OnFlyEditField;
use ReflectionMethod;

class ImportData
{
  private $dataColumn;

  public function __construct(CDataColumn $dataColumn)
  {
    $this->dataColumn = $dataColumn;
  }

  public function getImportData($row)
  {
    $data = $this->dataColumn->grid->dataProvider->data[$row];

    if( $this->dataColumn instanceof OnFlyEditField )
    {
      return $data[$this->dataColumn->name];
    }
    else if( $this->dataColumn instanceof BEditColumn )
    {
      return $data[$this->dataColumn->name];
    }
    else if( $this->dataColumn instanceof JToggleColumn )
    {
      return $data[$this->dataColumn->name];
    }
    else if( $this->dataColumn instanceof BImageColumn )
    {
      return $this->dataColumn->getImage($data);
    }
    else if( $this->dataColumn instanceof BProductAssignmentColumn )
    {
      //to-do: вывести id привязанных данных
      return '';
    }
    else if( $this->dataColumn instanceof BPopupColumn )
    {
      //to-do: вывести id привязанных данных
      return '';
    }
    else
    {
      return $this->getReflectionData($data, $row);
    }
  }

  private function getReflectionData($data, $row)
  {
    $reflectionMethod = new ReflectionMethod($this->dataColumn, 'renderDataCellContent');
    $reflectionMethod->setAccessible(true);

    ob_start();
    $reflectionMethod->invoke($this->dataColumn, $row, $data);
    $renderedData = ob_get_clean();

    return is_scalar($data) ? $this->dataColumn->getDataCellContent($row) : $renderedData;
  }
}