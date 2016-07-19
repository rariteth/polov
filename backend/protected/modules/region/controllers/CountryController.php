<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class CountryController extends BController
{
  public $name = 'Страны';

  public $modelClass = 'Country';

  public $position = 20;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);
    return $actions;
  }
}
?>