<?php

use argilla\order\domains\Order;

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class OperatorOrderListener extends \League\Event\AbstractListener
{

  /**
   * @param \League\Event\EventInterface $event
   * @param Order $order
   *
   * @return bool
   */
  public function handle(\League\Event\EventInterface $event, $order = null)
  {
    if(!Yii::app()->user->isCallcenterOperator())
      return false;

    $email = $order->getBuyer()->getEmail();
    $phone = $order->getBuyer()->getPhone();
    $phone = empty($phone) ? null : $phone;
    $name = $order->getBuyer()->getName();
    $name = empty($name) ? null : $name;

    if(empty($email) || empty($phone))
      return false;

    $user = $this->findUser($email);
    if(!$user)
    {
      $user = $this->createUser($email, $phone, $name);
      if($user == false)
        return false;

      $this->notify($user);
    }

    $this->updateBuyerId($order->getId(), $user->id);
  }

  protected function findUser($email)
  {
    $user = User::model()->findByAttributes(['email' => $email]);
    return $user;
  }

  protected function createUser($email, $phone = null, $name = null)
  {
    $password = Utils::generatePassword();
    $user = new User();
    $user->setAttributes([
      'login' => $email,
      'email' => $email,
      'password' => $password,
      'confirmPassword' => $password,
    ]);

    if($user->validate() && $user->save())
    {
      $profile = new UserProfile();
      $profile->setAttributes([
        'user_id' => $user->id,
        'name' => $name === null ? $email : $name,
        'phone' => $phone === null ? '' : $phone,
      ], false);
      $profile->save();
      $user->profile = $profile;
      return $user;
    }
    return false;
  }

  protected function notify(User $user)
  {
    Yii::app()->notification->send('UserRegistration', ['model' => $user, 'profile' => $user->profile], $user->email);
  }

  protected function updateBuyerId($orderId, $userId)
  {
    return Yii::app()->db->createCommand()->update('{{order}}', ['user_id' => $userId], 'id = :id', [':id' => $orderId]);
  }
}