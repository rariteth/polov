<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\order\interfaces\IBuyer;

Yii::import('frontend.share.components.FileLogManager');

class UserManager
{
  /**
   * @var DaoUser
   */
  private $userDao;

  public function __construct()
  {
    $this->userDao = new DaoUser();
  }

  /**
   * @param IBuyer $buyer
   *
   * @return User
   */
  public function getUserIdForBuyer(IBuyer $buyer)
  {
    $logger = new FileLogManager('autoregistration.log');
    $logger->showLog = false;

    try
    {
      if( $userId = $this->findUserIdForBuyer($buyer) )
      {
        return $userId;
      }

      $userId = $this->createUserForBuyer($buyer);
      $logger->log('Успешная регистрация пользователья id = '.$userId);
    }
    catch(Exception $e)
    {
      $logger->error('Ошибка. '.$e->getMessage());
      $userId = 0;
    }
    $logger->flush();

    return $userId;
  }

  public function findUserIdForBuyer(IBuyer $buyer)
  {
    if( $email = $buyer->getEmail() )
    {
      if( $userId = $this->findUserIdByEmail($email) )
        return $userId;

      if( $userId = $this->findUserIdByLogin($email) )
        return $userId;
    }

    if( $phone = $buyer->getPhone() )
    {
      if( $userId = $this->findUserIdByPhone($phone) )
        return $userId;

      if( $userId = $this->findUserIdByLogin($this->normalizePhone($phone)) )
        return $userId;
    }

    return null;
  }

  public function createUserForBuyer(IBuyer $buyer)
  {
    $user = new User();
    $userProfile = new UserProfile();

    if( $email = $buyer->getEmail() )
    {
      $user->email = $email;
      $user->login = User::clear($email);
    }

    if( $phone = $buyer->getPhone() )
    {
      $userProfile->phone = $phone;
      if( empty($user->login) )
        $user->login = User::clear($this->normalizePhone($phone));
    }

    $userProfile->name = $buyer->getName();

    $passwordLength = empty($user->email) ? 4 : 6;

    $password = Utils::generatePassword($passwordLength);
    $user->password = $password;
    $user->doHashPassword(null, null);
    $user->save(false);
    $userProfile->user_id = $user->id;
    $userProfile->save(false);

    $this->sendNotification($user->login, $userProfile->name, $email, $phone, $password);

    return $user->id;
  }

  protected function sendNotification($login, $name, $email = null, $phone = null, $password)
  {
    if( $email )
    {
      Yii::app()->notification->send('AutoRegistration', ['login' => $login, 'name' => $name, 'email' => $email, 'password' => $password], $email);
      return;
    }
    else if( $phone )
    {
      $smsSender = new SmsSender();

      // 70 символов max
      $message = "Инфо о заказе https://kupimvamvino.ru/l\nЛогин ".$login."\nПароль ".$password;
      //$response = $smsSender->send(ViewHelper::getClearPhone($phone, '7'), $message);
    }
  }

  protected function findUserIdByEmail($email)
  {
    $email = $this->normalizeEmail($email);
    $criteria = new CDbCriteria();
    $criteria->condition = "email != ''";
    $userList = $this->userDao->getUsersByCriteria($criteria);

    foreach($userList as $item)
    {
      $userEmail = $this->normalizeEmail(Arr::get($item, 'email'));

      if( $email === $userEmail )
        return $item['id'];
    }

    return null;
  }

  protected function findUserIdByLogin($login)
  {
    $user = $this->userDao->getUserByAttributes(['login' => $login]);

    return $user['id'];
  }

  protected function findUserIdByPhone($phone)
  {
    $phone = $this->normalizePhone($phone);
    $criteria = new CDbCriteria();
    $criteria->condition = "phone != ''";
    $userProfileList = $this->userDao->getUserProfileListByCriteria($criteria);

    foreach($userProfileList as $item)
    {
      $userPhone = $this->normalizePhone(Arr::get($item, 'phone'));

      if( $phone === $userPhone )
        return $item['user_id'];
    }

    return null;
  }

  protected function normalizeEmail($email)
  {
    return trim(strtolower($email), ' ');
  }

  protected function normalizePhone($phone)
  {
    return ViewHelper::getClearPhone($phone);
  }
}