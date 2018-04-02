<?php
/**
 * @author Alexey Tatarivov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2013 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controlers
 */
Yii::import('frontend.models.geoip.*');

class RegionController extends FController
{
  public function actionIndex()
  {
    $id = Yii::app()->request->getPost('id');

    if( Yii::app()->request->isAjaxRequest && $id )
    {
      $model = City::model()->findByPk($id);

      if( !empty($model) )
      {
       // Yii::app()->location->change($model->id);
        echo json_encode(array('status' => 'OK'));
        Yii::app()->end();
      }
    }

    throw new CHttpException(404, 'Страница не найдена');
  }

  public function actionSearch()
  {
    if( !Yii::app()->request->isAjaxRequest )
      throw new CHttpException(404, 'Страница не найдена');

    $query = trim(Yii::app()->request->getPost('query'));
    if( $query )
    {
      $criteria = new CDbCriteria();
      $criteria->addSearchCondition('name', $query);
      $criteria->limit = 10;

      $cities = City::model()->findAll($criteria);
      $list = array();
      foreach($cities as $city)
      {
        $index = count($list);
        $list[$index]['label'] = $city->name;
        $list[$index]['id'] = $city->id;
      }

      echo CJSON::encode(array(
        'list' => $list,
        'id' => $this->findCoincidence($query)
      ));
    }
  }

  public function actionCancelConfirm()
  {
    if( !Yii::app()->request->isAjaxRequest )
      throw new CHttpException(404, 'Страница не найдена');

   // Yii::app()->location->cancelConfirmRegion();
  }

  private function findCoincidence($query)
  {
    $criteria = new CDbCriteria();
    $criteria->condition = 'name LIKE :query';
    $criteria->params = array(':query' => $query);
    $city = City::model()->find($criteria);

    return $city ? $city->id : null;
  }
}