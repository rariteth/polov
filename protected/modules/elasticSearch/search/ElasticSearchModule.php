<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\search;
use Yii, BModule;
use argilla\elasticSearch\search\controllers\BSearchController;

Yii::import('backend.components.BModule');

class ElasticSearchModule extends BModule
{
  public $name = 'Поиск elasticSearch';

  public $showInMenu = false;

  public $controllerNamespace = 'argilla\elasticSearch\search\controllers';

  public $defaultController = BSearchController::class;

  public $position = 300;

  public $enabled = true;

  public $defaultDirectoriesToImport = [];

  public function init()
  {
    parent::init();
  }

  public function preinit()
  {
    parent::preinit();
    $this->registerControllerMap();
  }

  private function registerControllerMap()
  {
    $this->controllerMap['search'] = BSearchController::class;
  }
}