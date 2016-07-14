<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvAssignmentAggregate extends AssignmentAggregate
{
  public function prepareData(array $data)
  {
    $assignmentData = Arr::extractColumns($data, $this->configAttrList->getIndexList());
    $mergedData = Arr::mergeByColumnOnlyDifferent($assignmentData);
    $dividedData = $this->divide($mergedData);
    $diff = count($dividedData) > 0 ? Arr::getDiff($dividedData) : $dividedData;

    $preparedData = parent::prepareData($diff);

    return $preparedData;
  }

  protected function divide($data)
  {
    $associationData = array();

    foreach($this->configAttrList->getConfigAttributes() as $configAttribute)
    {
      //if( !($item = Arr::get($data, $configAttribute->getIndex())) )
        //continue;

      $index = $configAttribute->getIndex() !== false ? $configAttribute->getIndex() : Arr::uniqueKey($associationData, 'new');
      $item = $this->importDataProcessor->process($configAttribute, $data);
      $associationData[$index] = $item;
    }

    $dividedData = array();
    foreach($associationData as $elementIndex => $element)
    {
      if( is_array($element) )
      {
        foreach($element as $associationIndex => $elementItem)
        {
          if( !isset($dividedData[$associationIndex]) )
            $dividedData[$associationIndex] = $associationData;

          $dividedData[$associationIndex][$elementIndex] = $elementItem;
        }
      }
    }

    if( empty($dividedData) )
      $dividedData[] = $associationData;

    return $dividedData;
  }

  protected function createAssignmentContainer($assignment)
  {
    $associationData = array();

    foreach($this->configAttrList->getConfigAttributes() as $configAttribute)
    {
      if( !($item = $this->importDataProcessor->process($configAttribute, $assignment)) )
        continue;

      $attribute = $configAttribute->getAttribute();

      $assignmentContainer = new AssignmentContainer($attribute);

      if( is_string($item) )
        $assignmentContainer->setName($item);
      else
      {
        $assignmentContainer->setName($item['name']);
        $assignmentContainer->setSyncId($item['id']);
      }

      $associationData[$attribute] = $assignmentContainer;
    }

    return $associationData;
  }
}