<?php

namespace argilla\modules\menuAssignment\controllers;

use argilla\modules\assignment\controllers\AssignmentController;
use argilla\modules\menuAssignment\models\Menu;

class MenuAssignmentController extends AssignmentController implements \BackendMenuInterface
{
  public $name = 'Меню в разделах';

  public $modelClass = Menu::class;

  public $structureTree = [
    ['partition', 'section'],
    ['category']
  ];

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'product', [
      'id' => 'menuAssignment',
      'label' => $this->name,
      'url' => '/backend/menuAssignment/menuAssignment',
      'active' => false,
      'position' => 160,
      'icon' => ' fa-list-alt'
    ]);
  }
}