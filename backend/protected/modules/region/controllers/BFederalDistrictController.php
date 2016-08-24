<?php
class BFederalDistrictController extends BController
{
  public $name = 'Федеральные округа';

  public $modelClass = 'BFederalDistrict';

  public $position = 30;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);

    return $actions;
  }
}