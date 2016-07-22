<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.components.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');

class CsvNewsAggregatorConfig extends AbstractCsvAggregatorConfig
{
  const NEWS_CONF_SECTION = 'news';

  public function __construct()
  {
    $this->init();
  }

/*  public function createNewsAggregate()
  {
    return new NewsAggregate($this->getAttributes(self::NEWS_CONF_SECTION));
  }*/

  protected function init()
  {
    $import = new ImportDataProcessor();
    $help = $import->getHelpString();

    $configNews = new CsvConfigSection($this);
    $configNews->setName(self::NEWS_CONF_SECTION);

    $configNews->setFormatDescription('поле = [колонка][@('.$help.')[@...]');
    $configNews->addExample('id = ИД');
    $configNews->addExample('name = Название');
    $this->addConfigSection($configNews);
  }
}