<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.components.*');
Yii::import('frontend.extensions.argillaImport.importImageFromCsv.components.*');

class CsvImageAggregatorConfig extends AbstractCsvAggregatorConfig
{
  const IMAGE_CONF_SECTION = 'images';

  protected $uniqueAttribute;

  protected $fileListDelimiter = null;

  public function __construct()
  {
    $this->init();
  }

  public function createImageAggregate()
  {
    return new ImageAggregate($this->getAttributes(self::IMAGE_CONF_SECTION));
  }

  public function setUniqueAttribute($uniqueAttribute)
  {
    $this->uniqueAttribute = $uniqueAttribute;
  }

  public function getUniqueAttribute()
  {
    return $this->uniqueAttribute;
  }

  public function setFileListDelimiter($delimiter)
  {
    $this->fileListDelimiter = $delimiter;
  }

  public function getFileListDelimiter()
  {
    return $this->fileListDelimiter;
  }

  protected function init()
  {
    $import = new ImportDataProcessor();
    $help = $import->getHelpString();

    $configProduct = new CsvConfigSection($this);
    $configProduct->setName(self::IMAGE_CONF_SECTION);
    $configProduct->setFormatDescription('поле = [колонка][@('.$help.')[@...]');
    $configProduct->addExample('id = ИД');
    $configProduct->addExample('image = Изображение');
    $this->addConfigSection($configProduct);
  }
}