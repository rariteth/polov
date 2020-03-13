<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers
 */
class UserController extends FController
{
  public $layout = 'auth';
  public $pageSize = 10;

  public function actionLogin()
  {
    if( !Yii::app()->user->isGuest )
      $this->redirect($this->createUrl('userProfile/historyOrders'), true, 200);

    $this->breadcrumbs = array('Вход');

    $loginForm = new FForm('LoginForm', new Login());
    $loginForm->action = Yii::app()->controller->createUrl('user/login');
    $loginForm->ajaxSubmit = false;
    $loginForm->validateOnChange = false;
    $loginForm->validateOnSubmit = false;
    $loginForm->autocomplete = true;

    if( $loginForm->process() )
    {
      $this->redirect(Yii::app()->user->returnUrl);
      Yii::app()->end();
    }

    $this->render('login', array('loginForm' => $loginForm));
  }

  /**
   * Редирект на обычную авторизацию
   */
  public function actionLoginShortUrl()
  {
    Yii::app()->user->setReturnUrl($this->createAbsoluteUrl('userProfile/historyOrders'));
    $this->redirect($this->createUrl('user/login'));
  }

  public function actionLogout()
  {
    $returnUrl = Yii::app()->user->returnUrl;
    Yii::app()->user->logout(false);
    $this->redirect($returnUrl);
    Yii::app()->end();
  }

  public function actionRegistration()
  {
    if( Yii::app()->user->isGuest )
    {
      $this->breadcrumbs = array('Регистрация');

      $registrationForm = new FForm('UserRegistration', new User());
      $registrationForm->loadFromSession = true;
      $registrationForm->clearAfterSubmit = true;
      $registrationForm['profile']->model = new UserProfile(User::SCENARIO_REGISTRATION);

      if( Yii::app()->request->isPostRequest )
        $registrationForm->model->email = CHtml::encode(Yii::app()->request->getParam('email', ''));

      $registrationForm->ajaxValidation();

      if( Yii::app()->request->isAjaxRequest && $registrationForm->save() )
      {
        Yii::app()->notification->send(
          'UserRegistration',
          array(
            'model' => $registrationForm->model,
            'profile' => $registrationForm['profile']->model
          ),
          $registrationForm->model->email
        );

        Yii::app()->notification->send(
          'UserRegistrationBackend',
          array(
            'model' => $registrationForm->model,
            'profile' => $registrationForm['profile']->model
          ),
          null,
          'backend'
        );

        echo CJSON::encode(array(
          'status' => 'ok',
          'messageForm' => $this->textBlockRegister(
            'Успешная регистрация',
            'Регистрация успешно завершена'
          ),
          'removeElements' => array('registration-text')
        ));
        Yii::app()->end();
      }

      $this->render('registration', array('registrationForm' => $registrationForm));
    }
    else
    {
      $this->render('registration');
    }
  }

  public function actionRestore()
  {
    $this->breadcrumbs = array('Восстановление пароля');

    $userManager = new UserManager();
    $model = new RestorePassword();
    $model->setUserManager($userManager);

    $restoreForm = new FForm('UserRestore', $model);
    $restoreForm->validateOnChange = false;
    $restoreForm->setUserData = false;
    $restoreForm->ajaxValidation();

    if( Yii::app()->request->isAjaxRequest && $restoreForm->process() )
    {
      if( !empty($model->email) )
      {
        $userManager->generateUrlForRestore($model->getUserId());
        $restoreForm->responseSuccess(Yii::app()->controller->textBlockRegister(
          'Email успешно отправлен',
          'Вам на E-mail отправлены дальнейшие инструкции'
        ));
      }
      else
      {
        $userManager->restorePasswordThroughPhone($model->phone, $model->getUserId());
        $restoreForm->responseSuccess(Yii::app()->controller->textBlockRegister(
          'Sms восстановления паролья успешно отправлено',
          'На ваш номер телофона отправлено sms с новым паролем'
        ));
      }
    }
    else
      $this->render('restore', array('restoreForm' => $restoreForm));
  }

  public function actionRestorePasswordByHash($hash)
  {
    $this->breadcrumbs = array('Восстановление пароля');

    if( !($user = User::model()->findByAttributes(['restore_code' => $hash])) )
      $this->redirect(['user/restore']);

    $userManager = new UserManager();
    $userManager->restorePasswordThroughEmail($user->id);

    $this->render('restore', ['restoreForm' => 'Новый пароль выслан на ваш E-mail.']);
  }

  public function actionProfile()
  {
    $this->breadcrumbs = array(
      'Личный кабинет',
      'Мой профиль',
    );

    $model = User::model()->findByPk(Yii::app()->user->getId());

    $this->render('profile', array(
      'model' => $model,
    ));
  }

  public function actionData()
  {
    $this->breadcrumbs = array(
      'Личный кабинет',
      'Личные данные',
    );

    if( empty(Yii::app()->user->data->login) )
    {
      Yii::app()->user->data->scenario = User::SCENARIO_REGISTRATION;
      if( !empty(Yii::app()->user->data->socials) )
      {
        if( empty(Yii::app()->user->data->email) )
          Yii::app()->user->data->email = Yii::app()->user->getEmail();

        if( empty(Yii::app()->user->profile->name) )
          Yii::app()->user->profile->name = Yii::app()->user->getName();
      }
    }
    else
      Yii::app()->user->data->scenario = User::SCENARIO_CHANGE_EMAIL;

    $userForm = new FForm('UserData', Yii::app()->user->data);
    $userForm['profile']->model = Yii::app()->user->profile;
    // $userForm['profile']->elements['birthday']->form = $userForm['profile'];
    $userForm->ajaxValidation();

    if( Yii::app()->request->isAjaxRequest && $userForm->save() )
    {
      $userForm->responseSuccess(Yii::app()->controller->textBlockRegister(
        'Успешное изменение пользовательских данных',
        'Изменения сохранены'
      ));
    }

    $this->render('data', array('form' => $userForm));
  }

  public function actionChangePassword()
  {
    $this->breadcrumbs = array(
      'Личный кабинет',
      'Сменить пароль',
    );
    $model = User::model()->findByPk(Yii::app()->user->getId());
    $model->scenario = User::SCENARIO_CHANGE_PASSWORD;

    $form = new FForm('UserChangePassword', $model);
    $form->ajaxValidation();

    if( Yii::app()->request->isAjaxRequest && $form->save() )
    {
      Yii::app()->notification->send('UserChangePassword', array('model' => $form->model), $form->model->email);
      $form->responseSuccess(Yii::app()->controller->textBlockRegister(
        'Успешное изменение пароля',
        'Изменения сохранены'
      ));
    }

    $this->render('change_password', array('form' => $form));
  }

  public function actionHistoryOrders()
  {
    $this->breadcrumbs = array(
      'Личный кабинет',
      'История заказов',
    );

    $orderDataProvider = new FActiveDataProvider('OrderHistory');

    $this->render('history_orders', array('orderDataProvider' => $orderDataProvider));
  }

  public function actionSocial()
  {
    $this->breadcrumbs = array(
      'Мой профиль',
      'Мои социальные сети',
    );

    $socialManager = new SocialManager();

    $this->render('social', array('socials' => $socialManager->getSocialList()));
  }

  public function actionBindSocial($service)
  {
    if( isset($service) )
    {
      /**
       * @var $eauth EAuthServiceBase
       */
      $eauth = Yii::app()->eauth->getIdentity($service);
      $eauth->redirectUrl = $this->createAbsoluteUrl('userProfile/social');
      $eauth->cancelUrl = $this->createAbsoluteUrl('userProfile/social');

      try
      {
        if( $eauth->authenticate() )
        {
          if( $eauth->isAuthenticated )
          {
            $socialManager = new SocialManager();

            if( $socialManager->isAllowedUnbind() && $socialManager->isBinded($eauth) )
              $socialManager->unbindSocial($eauth);
            else
              $socialManager->bingSocial($eauth);
          }
          else
          {
            $eauth->cancel();
          }
        }

        $this->redirect($this->createAbsoluteUrl('userProfile/social'));
      }
      catch(EAuthException $e)
      {
        Yii::app()->user->setFlash('error', 'EAuthException: '.$e->getMessage());

        $eauth->redirect($eauth->getCancelUrl());
      }
    }
  }

  public function getMenu()
  {
    $menu = array(
      array(
        'label' => 'Мои заказы',
        'url' => array('userProfile/historyOrders'),
        'itemOptions' => array('class' => 'profile-history-icon')
      ),
      array(
        'label' => 'Личные данные',
        'url' => array('userProfile/data'),
        'itemOptions' => array('class' => 'profile-data-icon')
      ),
      array(
        'label' => 'Смена пароля',
        'url' => array('userProfile/changePassword'),
        'itemOptions' => array('class' => 'profile-data-icon')
      ),
      array(
        'label' => 'Выход',
        'url' => array('user/logout'),
        'itemOptions' => array('class' => 'profile-data-icon')
      ),
    );

    return $menu;
  }

  /*  public function actionUnsubscribe($hash)
    {
      if( !($userProfile = UserProfile::model()->findByAttributes(['unsubscribe_notification_hash' => $hash])) )
        throw new Http404Exception();

      $userProfile->not_send_notification = 1;
      $userProfile->save();

      $this->render('unsubscribe', ['message' => 'Вы успешно отписались от рассылки уведомлений']);
    }*/
}
