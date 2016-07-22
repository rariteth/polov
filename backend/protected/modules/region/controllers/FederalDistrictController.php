<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class FederalDistrictController extends BController
{
  public $name = 'Федеральные округа';

  public $modelClass = 'FederalDistrict';

  public $position = 30;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);
    return $actions;
  }
}
?>