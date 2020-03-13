<?php
namespace argilla\modules\assignment\components;

use Arr;
use Exception, CDataProvider;
use DaoAssignment;

class AssignmentTreeManager
{
  /**
   * @param CDataProvider $dataProvider
   * @param $assignments
   *
   * @throws Exception
   */
  public function setStructureFields(CDataProvider $dataProvider, $assignments, $structureChain)
  {
    $dao = new DaoAssignment();
    $structureList = $dao->getStructureList($structureChain);

    foreach($dataProvider->getData() as $record)
    {
      $structureLabels = [];
      foreach($structureChain as $element)
      {
        if( !($elementValue = Arr::get(Arr::get($assignments, $record->primaryKey), $element.'_id')) )
          continue;

        $structureLabels[$element] = Arr::get(Arr::get($structureList, $element, []), $elementValue, [['name' => '']])['name'];
      }
      if( !empty($structureLabels) )
        $record->fieldStructure = $structureLabels;
    }
  }

  /**
   * @param CDataProvider $dataProvider
   * @param $assignments
   * @param $field
   *
   * @throws Exception
   */
  public function setStructureField(CDataProvider $dataProvider, $assignments, $field)
  {
    $dao = new DaoAssignment();
    $structureList = $dao->getStructureList($field);

    foreach($dataProvider->getData() as $record)
    {
      $structureLabels = [];
      foreach([$field] as $element)
      {
        if( !($elementValue = Arr::get(Arr::get($assignments, $record->primaryKey), $element.'_id')) )
          continue;

        $structureLabels[$element] = Arr::get(Arr::get($structureList, $element, []), $elementValue, [['name' => '']])['name'];
      }
      if( !empty($structureLabels) )
        $record->fieldStructure = $structureLabels;
    }
  }
}