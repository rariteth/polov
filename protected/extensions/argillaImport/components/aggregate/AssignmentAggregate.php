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
      $associationData[] = $this->convertAssignment($assignment);
    }

    return $associationData;
  }

  protected function convertAssignment($assignment)
  {
    $associationData = array();

    foreach($this->config->getAssignmentAttributes() as $attribute => $index)
    {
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