<?php
namespace argilla\modules\remainder\controllers;

use argilla\modules\remainder\models\BWarehouse;
use Yii, BController, CMap;
Yii::import('backend.controllers.BController');

//use \argilla\ext\retailCrm\components\api\RetailCrmApi;
//Yii::import('backend.components.dumpStatus.DumpStatusManager');

class BWarehouseController extends BController  implements \BackendMenuInterface
{
  public $position = 200;

  public $name = 'Склады';

  public $modelClass = BWarehouse::class;

  public function actions()
  {
    return CMap::mergeArray(parent::actions(), array(
      'coordinates' => array(
        'class' => 'CoordinateAction',
        'modelName' => $this->modelClass,
        'addressAttribute' => 'address'
      )
    ));
  }

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'warehouse',
      'label' => 'Склады',
      'url' => '/backend/remainder/warehouse',
      'active' => false,
      'position' => 300,
      'icon' => ' fa-list-alt'
    ]);
  }
}