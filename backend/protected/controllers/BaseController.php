<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.controllers
 */
class BaseController extends BController
{
  public function actionIndex()
  {
    if( Yii::app()->user->isGuest )
    {
      $this->actionLogin();
    }
    else
    {
      $dashboard = new \backend\dashboard\Dashboard();
      $dashboard->addWidget(new \backend\components\alert\AlertDashboardWidget());
      $dashboard->addWidget(new \backend\order\widgets\LastOrdersListDashboardWidget());
      $dashboard->addWidget(new \backend\product\widgets\LastModifiedProductsDashboardWidget);
      $dashboard->addWidget(new \backend\order\widgets\OrdersChartDashboardWidget());

      $this->render('/base/dashboard', ['dashboard' => $dashboard]);
    }
  }

  /**
   * @throws CHttpException
   */
  public function actionError()
  {
    if( $error = Yii::app()->errorHandler->error )
    {
      if( $error['code'] === 404 && Yii::app()->user->isGuest )
      {
        Yii::app()->user->loginRequired();
        Yii::app()->end();
      }

      if( Yii::app()->request->isAjaxRequest )
        echo $error['message'];
      else
        $this->render('error', $error);
    }
  }

  /**
   * @throws BTestRedirectException
   */
  public function actionLogout()
  {
    Yii::app()->user->logout();
    $this->redirect(Yii::app()->homeUrl);
  }

  public function loadModel($id, $modelClass = null)
  {
    return null;
  }

  /**
   * @throws BTestRedirectException
   */
  private function actionLogin()
  {
    $model = new LoginForm();
    $ajax = Yii::app()->request->getPost('ajax');

    if( isset($ajax) && $ajax === 'login-form' )
    {
      echo CActiveForm::validate($model);
      Yii::app()->end();
    }

    $loginForm = Yii::app()->request->getPost('LoginForm');
    if( isset($loginForm) )
    {
      $model->attributes = $loginForm;

      if( $model->validate() && $model->login() )
      {
        if( $this->popup )
          $this->popupLoginFinish();
        else
          $this->redirect(Yii::app()->user->returnUrl);
      }
    }

    $this->layout = 'login';
    $this->pageTitle = Yii::app()->params->project.' - Авторизация';

    $this->render('login', array('model' => $model));
  }

  private function popupLoginFinish()
  {
    $this->render('popup_login_finish');
    Yii::app()->end();
  }
}
