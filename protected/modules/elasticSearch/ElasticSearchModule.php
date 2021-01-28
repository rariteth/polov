<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\elasticSearch;

use argilla\core\module\interfaces\UseConsoleCommand;
use argilla\core\module\Module;
use argilla\elasticSearch\similar\controllers\BSimilarController;
use argilla\elasticSearch\similar\controllers\BSimilarItemController;
use argilla\elasticSearch\synonym\controllers\BSearchSynonymController;
use Yii;
use argilla\elasticSearch\search\controllers\BSearchController;


class ElasticSearchModule extends Module implements UseConsoleCommand
{
  public $name = 'Elastic';

  // Поиск
  public $enabledSearch = true;

  //Похожие
  public $enabledSimilar = false;

  public $showInMenu = false;

  public $enabled = true;

  public $defaultDirectoriesToImport = [];

  public function preinit()
  {
    parent::preinit();

    $this->registerControllerMap();
  }

  public function getConsoleCommandList()
  {
    return [
      'es' => ['class' => \argilla\elasticSearch\common\commands\ElasticSearchCommand::class]
    ];
  }

  private function registerBackendControllers()
  {
    if($this->enabledSearch)
      $this->controllerMap['search'] = BSearchController::class;

    if($this->enabledSimilar)
    {
      $this->controllerMap['similar'] = BSimilarController::class;
      $this->controllerMap['similarItem'] = BSimilarItemController::class;
    }

    $this->controllerMap['searchSynonym'] = BSearchSynonymController::class;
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