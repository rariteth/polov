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

  public function actionSocialLogin($service)
  {
    if( isset($service) )
    {
      $this->socialRegistration($service);
    }
  }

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

  public function actionLogout()
  {
    $returnUrl = Yii::app()->user->returnUrl;
    Yii::app()->user->logout(false);
    $this->redirect($returnUrl);
    Yii::app()->end();
  }

  public function actionTokenLogin($token)
  {
      $returnUrl = Yii::app()->user->returnUrl;

      $identity = new TokenUserIdentity($token);
      if ($identity->authenticate() && Yii::app()->user->login($identity))
      {
          if (mb_strlen($returnUrl) > 1)
            $this->redirect($returnUrl);

          $this->redirect(['userProfile/historyOrders']);
      }

      throw new CHttpException(404, 'Токен не валидный');
  }

  public function actionTokenRestore()
  {
      $tokenUrl = '';

      $form = new FForm('TokenRestoreForm', new TokenRestore());
      $form->action = Yii::app()->controller->createUrl('user/tokenRestore');
      $form->ajaxSubmit = false;
      $form->validateOnChange = false;
      $form->validateOnSubmit = false;
      $form->autocomplete = false;

      if ($form->process())
      {
          $email = $form->model->email;

          if (!empty($email))
          {
              $user = User::model()->findByAttributes(['email' => $email]);
              $guid = Arr::get($user, 'external_id', null, true);
              if ($guid)
              {
                  $token = \oboima\model\OboimaToken::model()
                      ->whereCustomer($guid)
                      ->whereIsActive()
                      ->find();
                  if ($token)
                      $tokenUrl = $token->getUrl(true);
                  else
                      $form->model->addError('email', 'Токен не найден в базе');
              }
              else
              {
                  $form->model->addError('email', 'По указанному E-mail токен не найден в базе');
              }

              if (!$form->model->hasErrors())
              {
                  $form->sendNotification('miroshnichenko@shogo.ru', ['user' => $user, 'token' => $token]);
                  //$form->sendNotificationBackend(['user' => $user, 'token' => $token]);
              }
          }
      }

      $data = [
          'form' => $form,
          'tokenUrl' => $tokenUrl,
      ];

      $this->render('token_restore', $data);
  }

  /**
   * Редирект на обычную авторизацию
   */
  public function actionLoginShortUrl()
  {
    Yii::app()->user->setReturnUrl($this->createAbsoluteUrl('userProfile/historyOrders'));
    $this->redirect($this->createUrl('user/login'));
  }

  public function actionRegistration()
  {
    if( Yii::app()->user->isGuest )
    {
      // Регистрация запрещена
      $this->redirect($this->createUrl('user/login'));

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

  private function socialRegistration($service)
  {
    /**
     * @var $eauth EAuthServiceBase
     */
    $eauth = Yii::app()->eauth->getIdentity($service);
    $eauth->redirectUrl = Yii::app()->user->getReturnUrl($this->createAbsoluteUrl('index/index'));
    $eauth->cancelUrl = Yii::app()->user->getReturnUrl($this->createAbsoluteUrl('index/index'));

    try
    {
      if( $eauth->authenticate() )
      {
        $identity = new FUserSocialIdentity($eauth);

        if( $identity->authenticate() )
        {
          Yii::app()->user->login($identity);
          $eauth->redirect();
        }
        else
        {
          $eauth->cancel();
        }
      }

      Yii::app()->user->setFlash('success', 'Авторизация прошла успешно');

      // Something went wrong, redirect to login page
      $this->redirect(Yii::app()->user->getReturnUrl($this->createAbsoluteUrl('user/data')));
    }
    catch(EAuthException $e)
    {
      // save authentication error to session
      Yii::app()->user->setFlash('error', 'Ошибка авторизации: '.$e->getMessage());

      // close popup window and redirect to cancelUrl
      $eauth->redirect($eauth->getCancelUrl());
    }
  }
}
