<?php
class BAllRegionController extends BController
{
  public $name = 'Все регионы';

  public $position = 10;

  public $modelClass = 'BAllRegion';

  public function actions()
  {
    $actions = parent::actions();
    unset($actions['delete']);

    return $actions;
  }

  public function actionIndex()
  {
    /**
     * @var BAllRegion $model
     */
    $model = $this->createFilterModel();
    $dataProvider = $model->search();
    $dataProvider->attachEventHandler('onAfterFetchData', function (CEvent $event) {
      /**
       * @var BAllRegion $geo
       * @var BAllRegion[] $links
       * @var BAvailableRegion[] $availableCities
       * @var BCountry[] $countries
       */
      $countryIdList = [];
      $links = [];

      foreach($event->sender->getData() as $geo)
      {
        $countryIdList[$geo->id] = $geo->country;
        $links[$geo->id] = $geo;
      }

      $criteria = new CDbCriteria();
      $criteria->addInCondition('id', array_unique($countryIdList));
      $countries = Arr::indexBy(BCountry::model()->findAll($criteria), 'id');
      foreach($event->sender->getData() as $geo)
      {
        $name = isset($countries[$countryIdList[$geo->id]]) ? $countries[$countryIdList[$geo->id]]->name : '';
        $links[$geo->id]->setCountryName($name);
      }

      $criteria = new CDbCriteria();
      $criteria->addInCondition('id', array_keys($links));
      $availableCities = Arr::indexBy(BAvailableRegion::model()->resetScope()->findAll($criteria), 'id');
      foreach($availableCities as $availableCity)
      {
        $links[$availableCity->id]->setAvailableCity($availableCity);
      }
    });

    $this->render('index', array(
      'model' => $model,
      'dataProvider' => $dataProvider,
    ));
  }

  public function actionToggle($id, $attribute)
  {
    if( Yii::app()->request->isPostRequest )
    {
      if( $model = BAvailableRegion::model()->findByPk($id) )
      {
        $model->delete();
        echo 'off';
      }
      else
      {
        $model = BAllRegion::model()->findByPk($id);
        $model->createNode();
        echo 'on';
      }
    }
    else
    {
      throw new CHttpException(400, 'Invalid request. Please do not repeat this request again.');
    }
  }
}