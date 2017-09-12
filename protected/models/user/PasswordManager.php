<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.components.auth.FUserIdentity');

class PasswordManager
{
  public function generatePassword($passwordLength = 6)
  {
    return Utils::generatePassword($passwordLength);
  }

  public function createHash($login, $password)
  {
    return FUserIdentity::createPassword($login, $password);
  }
}