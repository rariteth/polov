<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product
 */
Yii::import('backend.components.BModule');
Yii::import('backend.modules.product.ProductModuleConfig');

class ProductModule extends BModule
{
  public $defaultController = 'BProduct';

  public $name = 'Каталог продукции';

  /** @var ProductModuleConfig */
  public $config;

  protected function preinit()
  {
    $this->config = ProductModuleConfig::getInstance();

    parent::preinit();

  }

  public function getThumbsSettings()
  {
    return array(
      'product' => array(
        'origin' => array(4500, 4500),
        'big' => array(855, 855),
        'pre' => array(376, 376),
      ),
      'productCategory' => array(
        'origin' => array(4500, 4500),
        'big' => array(855, 855),
        'pre' => array(376, 376),
      )
    );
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
    return [
      'backend.modules.product.models.dump.*',
      'backend.modules.product.models.behaviors.*',
      'backend.modules.product.modules.group.models.*',
      'backend.modules.product.modules.feature.models.*',
      'backend.modules.product.modules.elastic.models.*',
      'backend.modules.product.components.parameter.*',
      'backend.modules.product.components.dynamicStructureDropdown.*',
      'backend.modules.product.components.sync.export.*',
      'backend.modules.product.components.sync.import.*',
      'backend.modules.news.models.*',
      'backend.modules.tag.models.BTag',
    ];
  }
}
