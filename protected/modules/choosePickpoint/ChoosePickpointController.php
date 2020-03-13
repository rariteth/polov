<?php

namespace argilla\modules\choosePickpoint;

use argilla\modules\remainder\components\filters\PickpointWithLocationFilter;
use Yii, FController;

class ChoosePickpointController extends FController
{
  /** @var Interactor */
  private $interactor;

  /** @var Presenter */
  private $presenter;

  public function init()
  {
    parent::init();

    $this->interactor = new Interactor();
    $this->presenter = new Presenter();
  }

  public function actionChoosePickpoint()
  {
    $this->interactor->init(
      Yii::app()->request->getParam('id'),
      Yii::app()->controller->basket->getCollection(),
      new PickpointWithLocationFilter(Yii::app()->location->getCurrentLocation())
      );

    $this->presenter->run($this->interactor->getDataContainer());
  }
}