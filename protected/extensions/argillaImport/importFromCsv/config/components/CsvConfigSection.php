<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvConfigSection extends AbstractConfigSection
{
  public function setConfigAttributes($attributes)
  {
    $importDataProcessor = new ImportDataProcessor();

    $preparedAttributes = array();
    foreach($attributes as $id => $item)
    {
      $preparedAttributes[$id] = $item;

      if( $columnProperty = $importDataProcessor->extractColumnProperty($item) )
        $preparedAttributes[$id] = $columnProperty;
    }

    $this->aggregatorConfigLink->setAttributes($this->getName(), $this->getConfigAttributes($preparedAttributes));
  }

  /**
   * @param $attributes
   *
   *@return ColumnProperty[]|ConfigAttributeWithProperties[]
   */
  private function getConfigAttributes($attributes)
  {
    $configAttributes = array();

    foreach($attributes as $attribute => $data)
    {
      $headerName = is_array($data) ? Arr::cut($data, 0) : $data;
      $index = array_search($headerName, $this->header);

      //to-do: вынести проверку !isset($data['value']) в ImportDataProcessor
      if( $index === false && !isset($data['value']) )
        throw new RuntimeException('Не верно указано название колонки '.$headerName);

      if( is_array($data) )
      {
        $configAttributes[$attribute] = new ConfigAttributeWithProperties($attribute, $index, $data);
      }
      else
      {
        $configAttributes[$attribute] = new ConfigAttribute($attribute, $index);
      }
    }

    return $configAttributes;
  }
}