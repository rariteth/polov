<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.form.models
 *
 * @method static BCallback model(string $class = __CLASS__)
 *
 * @property $name
 * @property $phone
 * @property $time
 * @property $content
 * @property $date_create
 */
class BPromoCodeRequest extends BActiveRecord
{

  public function rules()
  {
    return array(
      array('phone, email, name', 'required'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('name, email', 'length', 'max' => 255),
      array('content', 'safe'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'order' => $alias.'.id DESC',
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name'        => 'Имя',
      'phone'       => 'Телефон',
      'email'       => 'E-mail',
      'content'     => 'Комментарий клиента',
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }
}