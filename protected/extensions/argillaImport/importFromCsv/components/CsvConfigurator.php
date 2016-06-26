<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class CsvConfigurator
{
  protected $header;

  protected $configFile;

  /**
   * @var ImportDataProcessor $importDataProcessor
   */
  protected $importDataProcessor;

  public function __construct($header, $path)
  {
    $this->header = $header;
    $this->configFile = $path.'/'.md5(serialize($header)).'.ini';
    $this->createConfigTemplate();
    $this->importDataProcessor = new ImportDataProcessor();
  }

  public function loadConfig()
  {
    $config = parse_ini_file($this->configFile, true);

    foreach($config as $groupName => $groupData)
    {
      foreach($groupData as $id => $item)
      {
        if( $groupName != 'parameters' && $columnProperty = $this->importDataProcessor->extractColumnProperty($item) )
          $config[$groupName][$id] = $columnProperty;
      }
    }

    return $config;
  }

  public function setAggregatorConfig(InterfaceAggregator $aggregator)
  {
    $config = $this->loadConfig();

    $this->setProductAttributes($config, $aggregator);
    $this->setAssignmentAttributes($config, $aggregator);
    $this->setParameterAttributes($config, $aggregator);
  }

  private function createConfigTemplate()
  {
    if( file_exists($this->configFile) )
      return;

    $configTemplate = ';Данные заголовка:'.PHP_EOL;

    foreach($this->header as $value)
      $configTemplate .= ';'.$value.PHP_EOL;

    $configTemplate .= PHP_EOL.PHP_EOL.PHP_EOL;
    $configTemplate .= ';Конфигурация'.PHP_EOL;
    $configTemplate .= PHP_EOL.'[product]'.PHP_EOL;
    $configTemplate .= ';Формат: поле = [колонка][@(url|defaultValue|value|price|int)[:value]][@...]'.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';id = ИД'.PHP_EOL;
    $configTemplate .= ';name = Название'.PHP_EOL;
    $configTemplate .= ';url = Url@url'.PHP_EOL;
    $configTemplate .= PHP_EOL.'[assignments]'.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';section_id = Раздел'.PHP_EOL;
    $configTemplate .= ';type_id = Тип'.PHP_EOL;
    $configTemplate .= ';category_id = Бренд'.PHP_EOL;
    $configTemplate .= PHP_EOL.'[parameters]'.PHP_EOL;
    $configTemplate .= ';Формат: Название по умолчанию = [новое название][@type:(text|checkbox)][@groupAssignment:section_id]'.PHP_EOL;
    $configTemplate .= ';Пример:'.PHP_EOL;
    $configTemplate .= ';Вес = text'.PHP_EOL;
    $configTemplate .= ';Размер = checkbox'.PHP_EOL;

    file_put_contents($this->configFile, $configTemplate);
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

  /**
   * @param $config
   * @param CsvAggregator $aggregator
   */
  private function setProductAttributes($config, $aggregator)
  {
    if( $productConfigAttributes = Arr::get($config, 'product') )
    {
      foreach($this->getConfigAttributes($productConfigAttributes) as $configAttribute)
      {
        $aggregator->getConfig()->addProductAttribute($configAttribute);
      }
    }
  }

  /**
   * @param $config
   * @param CsvAggregator $aggregator
   */
  private function setAssignmentAttributes($config, $aggregator)
  {
    if( $assignmentConfigAttributes = Arr::get($config, 'assignments') )
    {
      foreach($this->getConfigAttributes($assignmentConfigAttributes) as $configAttribute)
      {
        $aggregator->getConfig()->addAssignmentAttribute($configAttribute);
      }
    }
  }

  /**
   * @param $config
   * @param CsvAggregator $aggregator
   */
  private function setParameterAttributes($config, $aggregator)
  {
    if( !($parameterConfigAttributes = Arr::get($config, 'parameters')) )
      return;

    foreach($parameterConfigAttributes as $key => $value)
    {
      $index = array_search($key, $this->header);
      $aggregator->getConfig()->addParameterAttribute($index, ParamContainer::createByString($value, $key));
    }
  }
}