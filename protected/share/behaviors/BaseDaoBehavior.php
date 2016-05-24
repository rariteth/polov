<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.Arr');

class BaseDaoBehavior extends SBehavior
{
  const VARIANT_TABLE = '{{product_param_variant}}';

  const PARAMETER_NAME_TABLE = '{{product_param_name}}';

  const PARAMETER_TABLE = '{{product_param}}';

  const PRODUCT_TABLE = '{{product}}';

  const PRODUCT_ASSIGNMENT_TABLE = '{{product_assignment}}';

  const PRODUCT_SECTION_TABLE = '{{product_section}}';

  const PRODUCT_TYPE_TABLE = '{{product_type}}';

  const PRODUCT_CATEGORY_TABLE = '{{product_category}}';

  const PRODUCT_COLLECTION_TABLE = '{{product_collection}}';

  /**
   * @var CDbCommandBuilder $builder
   */
  protected $builder;

  public function init()
  {
    parent::init();

    $this->builder = new CDbCommandBuilder(Yii::app()->db->getSchema());
  }

  /**
   * @param array $array
   * @param string $index
   *
   * @return array
   */
  protected function indexData(array $array, $index)
  {
    return Arr::indexBy($array, $index);
  }
}