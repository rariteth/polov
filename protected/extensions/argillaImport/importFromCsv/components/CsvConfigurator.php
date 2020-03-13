<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.exception.WarningException');
class CsvConfigurator
{
  protected $header;

  protected $configFile;

  protected $fileName;

  public function __construct($header, $path, $file = '')
  {
    $this->header = $header;
    $this->configFile = $path.'/'.md5(serialize($header)).'.ini';
    $this->fileName = basename($file);
  }

  public function loadConfig(InterfaceCsvAggregatorConfig $aggregatorConfig)
  {
    $config = parse_ini_file($this->configFile, true, INI_SCANNER_RAW);
    $configSections = $aggregatorConfig->getConfigSections();

    foreach($config as $sectionName => $attributes)
    {
      if( isset($configSections[$sectionName]) )
      {
        $configSections[$sectionName]->setHeader($this->header);
        $configSections[$sectionName]->setConfigAttributes($attributes);
      }
    }
  }

  public function setAggregatorConfig(InterfaceCsvAggregatorConfig $aggregatorConfig)
  {
    $this->createConfigTemplate($aggregatorConfig);
    $this->loadConfig($aggregatorConfig);
  }

  private function createConfigTemplate(InterfaceCsvAggregatorConfig $aggregator)
  {
    if( file_exists($this->configFile) )
      return;

    if( !($configSections = $aggregator->getConfigSections()) )
      return;

    $configTemplate = '';
    if( !empty($this->fileName) )
      $configTemplate .= ';Кофиг создан по файлу '.$this->fileName.PHP_EOL.PHP_EOL;
    $configTemplate .= ';Данные заголовка:'.PHP_EOL;

    foreach($this->header as $value)
      $configTemplate .= ';'.$value.PHP_EOL;

    $configTemplate .= PHP_EOL.PHP_EOL.PHP_EOL;
    $configTemplate .= ';Конфигурация'.PHP_EOL;

    foreach($configSections as $configSection)
    {
      $configTemplate .= PHP_EOL.'['.$configSection->getName().']'.PHP_EOL;

      if( $description = $configSection->getFormatDescription() )
        $configTemplate .= ';Формат: '.$description.PHP_EOL;

      if( $examples = $configSection->getExamples() )
      {
        $configTemplate .= ';Пример:'.PHP_EOL;
        foreach($examples as $example)
          $configTemplate .= ';'.$example.PHP_EOL;
      }
    }

    file_put_contents($this->configFile, $configTemplate);

    throw new WarningException('Создан конфигурационный файл '.$this->configFile);
  }
}