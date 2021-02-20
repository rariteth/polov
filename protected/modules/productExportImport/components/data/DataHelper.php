<?php

namespace argilla\modules\productExportImport\components\data;

use Arr;

class DataHelper
{
  public function extractAllValues(array $dataList)
  {
    return array_map(function (array $cellsArray) {
      return array_map(function (Cell $cell) {
        return $cell->getFormattedValue();
      }, $cellsArray);
    }, $dataList);
  }

  public function extractFieldValues(string $fieldName, array $rowsArray)
  {
    return array_map(function (array $cellsArray) use ($fieldName) {
      /** @var Cell[] $cellsArray */
      return $cellsArray[$fieldName]->getFormattedValue();
    }, $rowsArray);
  }

  public function extractFieldsValues(array $fieldNameList, array $rowsArray)
  {
    return array_map(function (array $cellsArray) use ($fieldNameList) {

      $data = [];
      foreach($fieldNameList as $fieldName)
      {
        $data[$fieldName] = $cellsArray[$fieldName]->getFormattedValue();
      }
      return $data;

    }, $rowsArray);
  }

  public function getRelatedData($table): array
  {
    $daoCommon = new \DaoCommon("{{'.$table.'}}");
    return Arr::indexBy($daoCommon->getAll(), 'id');
  }
}