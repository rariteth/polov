<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class CityController extends BController
{
  public $name = 'Города';

  public $modelClass = 'City';

  public $position = 50;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);
    return $actions;
  }
}
?>