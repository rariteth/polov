<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.form.models
 *
 * @method static BBuyCheaperRequest model(string $class = __CLASS__)
 *
 * @property $name
 * @property $phone
 * @property $articul
 * @property $content
 */
class BBuyCheaperRequest extends BActiveRecord
{

  public function rules()
  {
    return array(
      array('phone', 'required'),
      array('phone', 'match', 'pattern' => '/^[+\d()\-\s]+$/'),
      array('articul', 'length', 'max' => 255),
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
      //'name'        => 'Имя',
      'phone'       => 'Телефон',
      'articul'   => 'Название товара',
      //'email'       => 'E-mail',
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
    $criteria->compare('articul', $this->articul, true);

    return $criteria;
  }
}