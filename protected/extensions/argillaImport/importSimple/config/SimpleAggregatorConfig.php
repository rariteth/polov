<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.components.*');

class SimpleAggregatorConfig extends AbstractCsvAggregatorConfig
{
  const WRITER_CONFIG_SECTION = 'writer';

  const FILE_CONFIG_SECTION = 'file';

  public function __construct()
  {
    $this->init();
  }

  protected function init()
  {
    $import = new ImportDataProcessor();
    $help = $import->getHelpString();

    $config = new CsvConfigSection($this);
    $config->setName(self::WRITER_CONFIG_SECTION);
    $config->setFormatDescription('поле = [колонка][@('.$help.')[@...]');
    $config->addExample('table = @value:{{product_feature}} ;таблица импорта');
    $config->addExample('groupIndex = @value:0 ;номер колонки с индексом для группировки записей');
    $config->addExample('uniqueAttribute = @value:id ;уникальный аттибут');
    $this->addConfigSection($config);

    $config = new CsvConfigSection($this);
    $config->setName(self::FILE_CONFIG_SECTION);
    $config->setFormatDescription('поле = [колонка][@('.$help.')[@...]');
    $config->addExample('id = Id');
    $config->addExample('name = Название');
    $this->addConfigSection($config);
  }
}