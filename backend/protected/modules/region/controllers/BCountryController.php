<?php
class BCountryController extends BController
{
  public $name = 'Страны';

  public $modelClass = 'BCountry';

  public $position = 20;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);

    return $actions;
  }
}