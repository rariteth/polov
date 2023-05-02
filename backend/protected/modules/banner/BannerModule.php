<?php
/**
 * @author Nikita Melnikov <melnikov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.banner
 */
Yii::import('backend.components.BModule');

class BannerModule extends BModule
{
  public $defaultController = 'BBanner';

  public $name = 'Маркетинг';

  public static $bannerLocations = array(
    'all' => 'Не важно', // Для доступа по url без привязки к локации
    'main_banner' => 'Банеры на главной',
    'main_solutions' => 'Банеры на главной(решения)',
    'catalog' => 'Каталог (Список продуктов)',
    'catalog_top' => 'Каталог (Под заголовком)',
    'catalog_filter' => 'Каталог (Под фильтром)',
    //'partition_rotator' => 'Ротатор в основных разделах',
  );

  public static $bannerGroups = array(
    'full' => 'Полноразмерный',
    '1/3' => '1/3',
    '2/3' => '2/3',
  );

  public function getUploadPath()
  {
    return Yii::app()->getFrontendRoot().$this->defaultUploadDir.'images'.'/';
  }

  public function getUploadUrl()
  {
    return Yii::app()->getFrontendUrl().$this->defaultUploadDir.'images'.'/';
  }

  protected function getExtraDirectoriesToImport()
  {
    return array(
      'backend.modules.product.models.*',
    );
  }
}
