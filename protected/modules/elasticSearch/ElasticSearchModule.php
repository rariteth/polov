<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch;
use argilla\elasticSearch\similar\controllers\BSimilarController;
use argilla\elasticSearch\similar\controllers\BSimilarItemController;
use Yii, BModule;
use argilla\elasticSearch\search\controllers\BSearchController;

Yii::import('backend.components.BModule');

class ElasticSearchModule extends BModule
{
  public $name = 'Elastic';

  public $enabled = true;

  public $showInMenu = false;

  public $defaultDirectoriesToImport = [];

  public function preinit()
  {
    parent::preinit();
    $this->registerControllerMap();
  }

  private function registerBackendControllers()
  {
    $this->controllerMap['search'] = BSearchController::class;
    $this->controllerMap['similar'] = BSimilarController::class;
    $this->controllerMap['similarItem'] = BSimilarItemController::class;
  }

  private function registerControllerMap()
  {
    switch(Yii::app()->getParams()->mode)
    {
      case 'backend':
      case 'console': // Для работы rbac
        $this->registerBackendControllers();
        break;
    }
  }
}