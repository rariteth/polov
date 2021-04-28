<?php

namespace argilla\modules\productExportImport\components\data;

use argilla\core\traits\Singleton;
use argilla\modules\productExportImport\entity\Cell;
use Arr;

/**
 * Class DataHelper
 * @method static self getInstance()
 */
class DataHelper
{
  use Singleton;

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
    $daoCommon = new \DaoCommon("{{".$table."}}");
    return Arr::indexBy($daoCommon->getAll(), 'id');
  }

  public function mergeOnlyNewData($newData, $oldDataList, $indexField = 'id')
  {
    $mergedData = array_filter(array_map(function ($newItem) use($oldDataList, $indexField) {
      $id = $newItem[$indexField];

      if(!($oldData = Arr::get($oldDataList, $id)))
       return $newItem;

      return $this->mergeColumn($newItem, $oldData);
    }, $newData));

    return $mergedData;
  }

  public function mergeColumn($newItem, $oldData)
  {
    $oldDataItem = Arr::extract($oldData, array_keys($newItem));
    $diff = array_diff_assoc($newItem, $oldDataItem);
    if(empty($diff))
      return null;
    return array_merge($oldData, $newItem);
  }
}