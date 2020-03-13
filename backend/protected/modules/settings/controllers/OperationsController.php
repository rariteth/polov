<?php
class OperationsController extends BController
{
  public $name = 'Операции';

  public $position = 50;

  public function actionIndex()
  {
    $this->render('index');
  }
}