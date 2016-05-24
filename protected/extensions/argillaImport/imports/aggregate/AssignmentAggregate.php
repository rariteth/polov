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

    foreach($this->config->getAssignmentAttributes() as $attribute => $columnConfig)
    {
      $value = $this->preProcessValue($columnConfig, $data);
      $value = $this->dataFilterByAttribute($attribute, $value);

      $associationData[$attribute] = $value;
    }

    return $associationData;
  }
}