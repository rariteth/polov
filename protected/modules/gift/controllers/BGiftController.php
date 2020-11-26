<?php

namespace argilla\modules\gift\controllers;

use argilla\modules\gift\models\BGiftGroup;

class BGiftController extends \BController implements \BackendMenuInterface
{
  public $modelClass = BGiftGroup::class;

  public $name = 'Подарки';

  public $showInMenu = false;

  public function initMenu()
  {
    \Yii::app()->menu->getMenuBuilder()->addThirdLevelElement('content', 'banner', [
      'id' => 'gift',
      'label' => 'Подарки',
      'url' => '/backend/gift/gift',
      'active' => false,
      'position' => 300,
      'icon' => ' fa-users'
    ]);
  }
}