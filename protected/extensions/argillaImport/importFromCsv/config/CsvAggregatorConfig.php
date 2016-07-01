<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.extensions.argillaImport.importFromCsv.config.components.*');

class CsvAggregatorConfig extends AbstractCsvAggregatorConfig
{
  const PRODUCT_CONF_SECTION = 'product';

  const ASSIGNMENT_CONF_SECTION = 'assignments';

  const PARAMETER_CONF_SECTION = 'parameters';

  public $groupBy = 0;

  public function __construct()
  {
    $this->init();
  }

  public function createProductAggregate()
  {
    return new ProductAggregate($this->getAttributes(self::PRODUCT_CONF_SECTION));
  }

  public function createAssignmentAggregate()
  {
    return new CsvAssignmentAggregate($this->getAttributes(self::ASSIGNMENT_CONF_SECTION));
  }

  public function createParameterAggregate()
  {
    return new CsvParameterAggregate($this->getAttributes(self::PARAMETER_CONF_SECTION));
  }

  protected function init()
  {
    $configProduct = new CsvConfigSection($this);
    $configProduct->setName(self::PRODUCT_CONF_SECTION);
    $configProduct->setFormatDescription('поле = [колонка][@(url|defaultValue:value|value:value|price|int|replace:from->to|isset)[@...]');
    $configProduct->addExample('id = ИД');
    $configProduct->addExample('name = Название');
    $configProduct->addExample('url = Url@url');
    $this->addConfigSection($configProduct);

    $configAssignment = new CsvConfigSection($this);
    $configAssignment->setName(self::ASSIGNMENT_CONF_SECTION);
    $configAssignment->setFormatDescription('поле = [колонка][@(url|defaultValue:value|value:value|price|int|replace:from->to|isset)[@...]');
    $configAssignment->addExample('section_id = Раздел');
    $configAssignment->addExample('type_id = Тип');
    $configAssignment->addExample('category_id = Бренд');
    $this->addConfigSection($configAssignment);

    $configParams = new CsvParamConfigSection($this);
    $configParams->setName(self::PARAMETER_CONF_SECTION);
    $configParams->setFormatDescription('Название по умолчанию = [новое название][@type:(text|checkbox)][@groupAssignment:section_id][@paramNameSyncId:value][@paramNameId:value]');
    $configParams->addExample('Вес = text');
    $configParams->addExample('Размер = checkbox');
    $this->addConfigSection($configParams);
  }

  /*
  private $productAttributesCache;
  private $assignmentAttributesCache;
  public function getProductAttributes()
  {
    if( !isset($this->productAttributesCache) )
    {
      $this->productAttributesCache = ImportHelper::convertColumnIndexes($this->productAttributes);
    }

    return $this->productAttributesCache;
  }

  public function getAssignmentAttributes()
  {
    if( !isset($this->assignmentAttributesCache) )
    {
      $this->assignmentAttributesCache = ImportHelper::convertColumnIndexes($this->assignmentAttributes);
    }

    return $this->assignmentAttributesCache;
  }*/
}