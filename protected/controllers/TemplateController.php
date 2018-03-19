<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */
class TemplateController extends FController
{
  protected function beforeAction($action)
  {
    if( !YII_DEBUG )
    {
      throw new CHttpException(404, 'Страница не найдена');
    }

    return parent::beforeAction($action);
  }

  public function actionIndex($url)
  {
    if( !file_exists(Yii::getPathOfAlias('frontend.views.template').DIRECTORY_SEPARATOR.$url.'.php') )
      throw new CHttpException(500, 'Файл '.$url.' не найден');

    $this->breadcrumbs = array('Шаблон '.$url);

    if( file_exists(Yii::getPathOfAlias('frontend.views.layouts').DIRECTORY_SEPARATOR.$url.'.php') )
      $this->layout = $url;

    $this->render($url);
  }

  public function actionBasket($step)
  {
    $this->basket->clear();
    $this->basket->collection->add(array('type' => 'product', 'id' => 10000));
    $this->basket->collection->add(array('type' => 'product', 'id' => 10001));
    $this->basket->collection->add(array('type' => 'product', 'id' => 10002));
    $this->basket->collection->add(array('type' => 'product', 'id' => 10003));

    switch( $step )
    {
      case 1:
        $this->forward('order/firstStep', false);
      break;

      case 2:
        $this->forward('order/secondStep', false);
      break;

      case 3:
        Yii::app()->session['orderSuccess'] = true;
        Yii::app()->session['orderId'] = 1;
        $this->forward('order/thirdStep', false);
      break;
    }

    $this->basket->clear();
  }

  public function actionProfileData($url)
  {
    $login = new Login();
    $login->login = Yii::app()->request->getParam('empty', false) ? 'test2' : 'test';
    $login->password = '123';
    $login->authenticate(null, null);

    switch( $url )
    {
      case 'personal':
        $this->forward('userProfile/data', false);
      break;

      case 'personal_password':
        $this->forward('userProfile/changePassword', false);
        break;

      case 'personal_history':
        $this->forward('userProfile/historyOrders', false);
      break;
    }

    Yii::app()->user->logout(false);
  }

  public function actionEmail()
  {
    $data = array();
    $data['host'] = Yii::app()->request->hostInfo;
    $data['project'] = Yii::app()->params->project;
    $data['subject'] = Yii::app()->params->project;

    if( $contact = $this->getHeaderContacts() )
    {
      $data['emails'] = $contact->getFields('emails');
      $data['email'] = Arr::get($data['emails'], 0, '');
      $data['phones'] = $contact->getFields('phones');
      $data['phone'] = Arr::get($data['phones'], 0, '');
    }
    $repository = new \argilla\order\repository\OrderRepository();
    $data['model'] = $repository->getOrderById(21);
    $data['order'] = $data['model'];

    $content = $this->renderPartial('frontend.views.email.order', $data, true);
    $this->renderPartial('frontend.views.email.layouts.main', CMap::mergeArray($data, array('content' => $content)), false, true);
  }

  public function actionBonusEmail()
  {
    $data = array();
    $data['host'] = Yii::app()->request->hostInfo;
    $data['project'] = Yii::app()->params->project;
    $data['subject'] = Yii::app()->params->project;

    if( $contact = $this->getHeaderContacts() )
    {
      $data['emails'] = $contact->getFields('emails');
      $data['email'] = Arr::get($data['emails'], 0, '');
      $data['phones'] = $contact->getFields('phones');
      $data['phone'] = Arr::get($data['phones'], 0, '');
    }
    $repository = new \argilla\order\repository\OrderRepository();
    $data['model'] = $repository->getOrderById(2);
    $data['order'] = $data['model'];

    $content = $this->renderPartial('frontend.views.email.bonus', $data, true);
    $this->renderPartial('frontend.views.email.layouts.main', CMap::mergeArray($data, array('content' => $content)), false, true);
  }
}
