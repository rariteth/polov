<?php
class BCityController extends BController
{
  public $name = 'Города';

  public $modelClass = 'BCity';

  public $position = 50;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);

    return $actions;
  }
}