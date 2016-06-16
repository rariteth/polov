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

  public function __construct($header, $path)
  {
    $this->header = $header;
    $this->configFile = $path.'/'.md5(serialize($header)).'.ini';
    $this->createConfigTemplate();
  }

  public function loadConfig()
  {
    return parse_ini_file($this->configFile, true);
  }

  /**
   * @param InterfaceAggregator $aggregator
   */
  public function setAggregatorConfig(InterfaceAggregator $aggregator)
  {
    $config = $this->loadConfig();

    if( $productConfigAttributes = Arr::get($config, 'product') )
    {
      $aggregator->getConfig()->productAttributes = $this->getHeaderAttributes($productConfigAttributes);
    }

    if( $assignmentConfigAttributes = Arr::get($config, 'assignments') )
    {
      $aggregator->getConfig()->assignmentAttributes = $this->getHeaderAttributes($assignmentConfigAttributes);
    }

    if( $parameterConfigAttributes = Arr::get($config, 'parameters') )
    {
      $aggregator->getConfig()->parameterAttributes = $this->getHeaderAttributes($parameterConfigAttributes);
    }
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
    $configTemplate .= '[product]'.PHP_EOL;
    $configTemplate .= ';пример:'.PHP_EOL;
    $configTemplate .= ';id = ИД'.PHP_EOL;
    $configTemplate .= ';name = Название'.PHP_EOL;
    $configTemplate .= '[assignments]'.PHP_EOL;
    $configTemplate .= ';section_id = Раздел'.PHP_EOL;
    $configTemplate .= ';type_id = Тип'.PHP_EOL;
    $configTemplate .= ';category_id = Бренд'.PHP_EOL;
    $configTemplate .= '[parameters]'.PHP_EOL;
    $configTemplate .= ';Вес = text'.PHP_EOL;
    $configTemplate .= ';Размер = checkbox'.PHP_EOL;

    file_put_contents($this->configFile, $configTemplate);
  }

  private function getHeaderAttributes($productConfigAttributes)
  {
    $productAttributes = array();

    foreach($productConfigAttributes as $attribute => $headerName)
    {
      $index = array_search($headerName, $this->header);
      if( $index !== false )
        $productAttributes[$attribute] = $index;
    }

    return $productAttributes;
  }
}