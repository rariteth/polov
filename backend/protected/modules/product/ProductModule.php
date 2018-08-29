<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product
 */
Yii::import('backend.components.BModule');

class ProductModule extends BModule
{
  public $defaultController = 'BProduct';

  public $name = 'Каталог продукции';

  /**
   * @return array
   */
  public function getStructureDeclaration()
  {
    return [
      'category' => 'country',
      'collection' => 'category'
    ];
  }

  /**
   * 'структурный тип' => 'Название родительского раздела'
   * @return array
   */
  public function getStructureParentLabels()
  {
    return [
      'partition' => 'Основной раздел',
      'category' => 'Страны',
      'collection' => 'Производители',
      //'section' => 'Основной раздел',
      //'type' => 'Раздел',
    ];
  }

  public function getThumbsSettings()
  {
    return array(
      'product' => array(
        'origin' => array(4500, 4500),
        'big' => array(505, 1024),
        'pre' => array(294, 640),
      ),
      'productCollection' => [
        'origin' => [4500, 4500],
        'pre' => [292, 277]
      ]
    );
  }

  public function getUploadPath()
  {
    if( Yii::app()->controller->id == 'productCollection' )
      return Yii::app()->getFrontendRoot().$this->defaultUploadDir.'collection/';

    return parent::getUploadPath();
  }

  public function getUploadUrl()
  {
    if( Yii::app()->controller->id == 'productCollection' )
      return Yii::app()->getFrontendUrl().$this->defaultUploadDir.'collection/';

    return parent::getUploadUrl();
  }

  /**
   * Задаем параметры наложения ватермарка на изображения
   *
   * @return array
   *
   * Example:
   *
   * return array(
   *  'product' => array(
   *    'pre' => array(
   *      'image' => 'watermarks/pre.png',
   *      'position' => 'centerBottom',
   *      'offsetX' => 0,
   *      'offsetY' => -20,
   *      ),
   *    ),
   *  );
   */
  public function getWatermarkSettings()
  {
    return array();
  }

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.behaviors.*',
      'backend.modules.product.modules.group.models.*',
      'backend.modules.product.modules.feature.models.*',
      'backend.modules.news.models.*',

      'backend.modules.product.components.sync.export.*',
      'backend.modules.product.components.sync.import.*',

      'backend.modules.product.modules.elastic.models.*',
      'backend.modules.tag.models.BTag'
    );
  }
}