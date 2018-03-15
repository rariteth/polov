<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.components.*');

class CommonAssociationAggregatorConfig extends AbstractCsvAggregatorConfig
{
  const ASSOCIATION_CONF_SECTION = 'association';

  public function __construct()
  {
    $this->init();
  }

  protected function init()
  {
    $import = new ImportDataProcessor();
    $help = $import->getHelpString();

    $config = new CsvConfigSection($this);
    $config->setName(self::ASSOCIATION_CONF_SECTION);
    $config->setFormatDescription('поле = [колонка][@('.$help.')[@...]');
    $config->addExample('src_id = IE_ID');
    $config->addExample('dst_id = IP_PROP4584');
    $config->addExample('group = @value:color');
    $this->addConfigSection($config);
  }
}