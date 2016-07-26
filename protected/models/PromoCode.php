<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static PromoCode model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $code
 * @property string $notice
 * @property integer $disposable
 * @property integer $active
 */
class PromoCode extends FActiveRecord
{
  public function rules()
  {
    return array(
      array('code, notice, disposable, active', 'required'),
      array('disposable, active', 'numerical', 'integerOnly' => true),
      array('code, notice', 'length', 'max' => 255),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'code' => 'Code',
      'notice' => 'Notice',
      'disposable' => 'Disposable',
      'active' => 'Active',
    ));
  }
}