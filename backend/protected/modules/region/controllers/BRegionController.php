<?php
class BRegionController extends BController
{
  public $name = 'Области';

  public $modelClass = 'BRegion';

  public $position = 40;

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);

    return $actions;
  }
}