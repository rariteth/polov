<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.user
 */
Yii::import('backend.modules.user.UserModule');

class UserScoreModule extends UserModule
{
  public $defaultController = 'BUserScore';
}