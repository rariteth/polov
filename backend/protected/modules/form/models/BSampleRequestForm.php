<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2020 Shogo
 * @license http://argilla.ru/LICENSE
 * @method static BSampleRequestForm model(string $class = __CLASS__)
 * @property string $id
 * @property string $name
 * @property string $phone
 * @property string $phone_whatsap
 * @property string $phone_telegram
 * @property string $email
 * @property string $date
 * @property integer $viewed
 * @property string $url
 */
class BSampleRequestForm extends BActiveRecord
{
  public function behaviors()
  {
    return array(
      'dateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'date',
      )
    );
  }
  
  public function defaultScope()
  {
    return [
      'order' => 'date DESC'
    ];
  }
  
  
  public function rules()
  {
    return array(
      array('phone_telegram, phone_whatsapp, email', 'orOneRequired'),
      array('viewed', 'numerical', 'integerOnly' => true),
      array('name, phone_whatsapp, phone_telegram, email, url', 'length', 'max' => 255),
      array('email', 'email'),
      array('id, name, phone_telegram, phone_whatsapp, email, date, viewed, url', 'safe', 'on' => 'search'),
    );
  }
  
  public function orOneRequired($attribute, $params)
  {
    if( empty($this->email) && empty($this->phone_whatsapp) && empty($this->phone_telegram) )
    {
      $this->addError($attribute, 'Заполните одно из полей.');
      
      return false;
    }
    
    return true;
  }
  
  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'date' => 'Создано',
      'viewed' => 'Просмотрено',
      'url' => 'Отправлено со страницы',
      'phone_whatsapp' => 'Whatsapp',
      'phone_telegram' => 'Telegram',
    ));
  }
  
  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('phone_whatsapp', $this->phone_whatsapp, true);
    $criteria->compare('phone_telegram', $this->phone_telegram, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('date', $this->date, true);
    $criteria->compare('viewed', $this->viewed);
    $criteria->compare('url', $this->url, true);
    
    return $criteria;
  }
}