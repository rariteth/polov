<?php
/**
 * User: tatarinov
 * Date: 30.10.12
 */
class RegionController extends BController
{
  public $name = 'Области';

  public $modelClass = 'Region';

  public $position = 40;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);
    return $actions;
  }
}
?>