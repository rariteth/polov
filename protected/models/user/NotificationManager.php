<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class NotificationManager
{
  private $smsSender;

  public function __construct()
  {
    $this->smsSender = new SmsSender();
  }

  public function registrationNewUser($login, $name, $email = null, $phone = null, $password)
  {
    if( $email )
    {
      Yii::app()->notification->send('AutoRegistration', ['login' => $login, 'name' => $name, 'email' => $email, 'password' => $password], $email);
    }
    else if( $phone )
    {
      // 70 символов max
      $message = "Инфо о заказе ".Yii::app()->notification->detectHost()."/l\nЛогин ".$login."\nПароль ".$password;
      $response = $this->smsSender->send(ViewHelper::getClearPhone($phone, '7'), $message);
    }
  }

  public function generateNewPasswordForPhone($phone, $login, $password)
  {
    // 70 символов max
    $message = "Логин ".$login."\nНовый пароль ".$password;
    $response = $this->smsSender->send(ViewHelper::getClearPhone($phone, '7'), $message);
  }

  public function generateNewPasswordForEmail($email, $userName, $login, $password)
  {
    Yii::app()->notification->send('UserRestorePassword', [
      'userName' => $userName,
      'login' => $login,
      'password' => $password
    ],
      $email
    );
  }

  public function sendRestoreUrlOnEmail($email, $userName, $restoreUrl)
  {
    Yii::app()->notification->send('UserRequestRestorePassword', ['userName' => $userName, 'restoreUrl' => $restoreUrl], $email);
  }
}