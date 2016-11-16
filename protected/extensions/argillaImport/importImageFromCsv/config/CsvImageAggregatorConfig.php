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

  protected function init()
  {
    $configProduct = new CsvConfigSection($this);
    $configProduct->setName(self::IMAGE_CONF_SECTION);
    $configProduct->setFormatDescription('поле = [колонка][@(url|defaultValue:value|value:value|price|int|replace:from->to|isset)[@...]');
    $configProduct->addExample('id = ИД');
    $configProduct->addExample('image = Изображение');
    $this->addConfigSection($configProduct);
  }
}