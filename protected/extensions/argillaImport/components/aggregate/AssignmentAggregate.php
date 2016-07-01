<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class AssignmentAggregate extends AbstractAggregate
{
  public function prepareData(array $data)
  {
    $associationData = array();

    foreach($data as $assignment)
    {
      $associationData[] = $this->createAssignmentContainer($assignment);
    }

    return $associationData;
  }

  protected function createAssignmentContainer($assignment)
  {
    $associationData = array();

    foreach($this->configAttrList->getConfigAttributes() as $configAttribute)
    {
      $attribute = $configAttribute->getAttribute();
      $index = $configAttribute->getIndex();

      if( !($item = Arr::get($assignment, $index)) )
        continue;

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