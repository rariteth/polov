<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\order\interfaces\IBuyer;

Yii::import('frontend.share.components.FileLogManager');
Yii::import('frontend.models.user.User');
Yii::import('frontend.models.user.PasswordManager');
Yii::import('frontend.models.user.NotificationManager');

class UserManager
{
  /**
   * @var DaoUser
   */
  private $userDao;

  private $passwordManager;

  private $notificationManager;

  private $userData;

  public function __construct()
  {
    $this->userDao = new DaoUser();
    $this->passwordManager = new PasswordManager();
    $this->notificationManager = new NotificationManager();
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
    $user->save(false);
    $userProfile->user_id = $user->id;
    $userProfile->save(false);

    $passwordLength = empty($user->email) ? 4 : 6;
    $password = $this->passwordManager->generatePassword($passwordLength);
    $this->setPassword($password, $user->id);

    //TODO: refs #47089 $this->notificationManager->registrationNewUser($user->login, $userProfile->name, $email, $phone, $password);

    return $user->id;
  }

  public function generateUrlForRestore($userId)
  {
    $userData = $this->getUserData($userId);
    $userProfileData = $this->userDao->getUserProfile(['user_id' => $userId]);
    $restoreCode = md5(mt_rand().$userId);
    $this->userDao->updateUser(['restore_code' => $restoreCode], ['id' => $userId]);
    $restoreUrl = Yii::app()->notification->detectHost().'/user/restore/'.$restoreCode;
    //TODO: refs #47089 $this->notificationManager->sendRestoreUrlOnEmail($userData['email'], $userProfileData['name'], $restoreUrl);
  }

  public function restorePasswordThroughEmail($userId)
  {
    $userData = $this->getUserData($userId);
    $userProfileData = $this->userDao->getUserProfile(['user_id' => $userId]);

    $newPassword = $this->passwordManager->generatePassword(6);
    $this->setPassword($newPassword, $userId);

    $this->notificationManager->generateNewPasswordForEmail($userData['email'], $userProfileData['name'], $userData['login'], $newPassword);
  }

  public function restorePasswordThroughPhone($phone, $userId)
  {
    $userData = $this->getUserData($userId);
    $newPassword = $this->passwordManager->generatePassword(4);
    $this->setPassword($newPassword, $userId);
    //TODO: refs #47089 $this->notificationManager->generateNewPasswordForPhone($phone, $userData['login'], $newPassword);
  }

  public function findUserIdByPhone($phone)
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

  public function findUserIdByEmail($email)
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

  public function normalizePhone($phone)
  {
    return ViewHelper::getClearPhone($phone);
  }

  protected function setPassword($password, $userId)
  {
    $userData = $this->getUserData($userId);
    $passwordHash = $this->passwordManager->createHash($userData['login'], $password);
    $this->userDao->updateUser(['password_hash' => $passwordHash, 'restore_code' => ''], ['id' => $userId]);
  }

  protected function findUserIdByLogin($login)
  {
    $user = $this->userDao->getUserByAttributes(['login' => $login]);

    return $user['id'];
  }

  protected function normalizeEmail($email)
  {
    return trim(strtolower($email), ' ');
  }

  protected function getUserData($userId, $refresh = false)
  {
    if( empty($this->userData[$userId]) || $refresh )
    {
      $this->userData[$userId] = $this->userDao->getUserByAttributes(['id' => $userId]);
    }

    return $this->userData[$userId];
  }
}