<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class RestorePassword
 *
 * @property $email_or_phone
 */
class RestorePassword extends CFormModel
{
  public $email_or_phone;

  public $email;

  public $phone;

  protected $userId;

  /**
   * @var UserManager
   */
  protected $userManager;

  public function setUserManager(UserManager $userManager)
  {
    $this->userManager = $userManager;
  }

  public function rules()
  {
    return [
      ['email_or_phone', 'required'],
      ['email_or_phone', 'checkField'],
    ];
  }

  public function attributeLabels()
  {
    return ['email_or_phone' => 'E-mail/Мобильный телефон'];
  }

  public function checkField()
  {
    $this->email_or_phone = trim($this->email_or_phone);

    if( $this->isEmail($this->email_or_phone) )
    {
      $emailValidator = new CEmailValidator();
      if( !$emailValidator->validateValue($this->email_or_phone) )
      {
        $this->addError('email_or_phone', 'Не првапильные формат e-mail');
        return;
      }
      $this->email = $this->email_or_phone;

      if( !($this->userId = $this->userManager->findUserIdByEmail($this->email)) )
      {
        $this->addError('email_or_phone', CHtml::encode($this->email_or_phone).' не найден');
        return;
      }
    }
    else
    {
      $this->phone = $this->userManager->normalizePhone($this->email_or_phone);

      if( !($this->userId = $this->userManager->findUserIdByPhone($this->phone)) )
      {
        $this->addError('email_or_phone', 'Телефон '.CHtml::encode($this->email_or_phone).' не найден');
        return;
      }
    }
  }

  /**
   * return User
   */
  public function getUserId()
  {
    return $this->userId;
  }

  protected function isEmail($field)
  {
    return strpos($field, '@') !== false;
  }
}