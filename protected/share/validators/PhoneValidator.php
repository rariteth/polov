<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример использования:
 * public function rules()
 * {
 *   return [
 *     ['phone', 'PhoneValidator'],
 *   ];
 * }
 */
class PhoneValidator extends CValidator
{
  /**
   * @var int $length - количество цифр без 8 или 7
   */
  public $length = 10;

  protected function validateAttribute($object, $attribute)
  {
    $value = ViewHelper::getClearPhone($object->$attribute);

    if( function_exists('mb_strlen') )
      $length = mb_strlen($value);
    else
      $length = strlen($value);

    if( $length !== ($this->length + 2) )
    {
      $message = Yii::t('yii', '{attribute} введен не верно.');
      $this->addError($object, $attribute, $message);
    }
  }
}