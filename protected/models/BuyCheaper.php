<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BuyCheaper model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $phone
 * @property string $date
 * @property string $notice
 * @property string $name
 * @property string $articul
 * @property string $url
 */
class BuyCheaper extends FActiveRecord
{
  public function tableName()
  {
    return '{{buy_cheaper_form}}';
  }

  public function rules()
  {
    return array(
      array('phone', 'required'),
      array('phone', 'PhoneValidator'),
      array('phone, name, articul, url', 'length', 'max' => 255),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'phone' => 'Телефон',
      'name' => 'Название',
      'articul' => 'Артикул',
      'url' => 'Url'
    ]);
  }
}