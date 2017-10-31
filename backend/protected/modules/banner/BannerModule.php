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
    'rotator' => 'Ротатор на главной',
    'main_banner' => 'Банеры на главной',
    'catalog_bottom_popup' => 'Каталог низ (всплывающий)',
    'catalog' => 'Каталог верх',
    'catalog_left' => 'Каталог слева',
    'catalog_left_selection' => 'Каталог слева от подбора',
    'partition' => 'Основной раздел',
    'partition_rotator' => 'Ротатор в основных разделах',
  );

  public static $bannerGroups = array(
    '1/3' => '1/3',
    '2/3' => '2/3',
    'line' => 'Line',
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
