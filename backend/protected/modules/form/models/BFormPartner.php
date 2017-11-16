<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BFormPartner model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $orgname
 * @property string $domain
 * @property string $business
 * @property string $region
 * @property string $name
 * @property string $office_position
 * @property string $phone
 * @property string $email
 * @property string $comment
 * @property integer $visible
 * @property string $created_at
 * @property string $updated_at
 * @property integer $type
 * @property string file
 */
class BFormPartner extends BActiveRecord
{
  const TYPE_PARTNER = 1;

  const TYPE_PROVIDER = 2;

  public static function typeLabels()
  {
    return [
      self::TYPE_PARTNER => 'Партнер',
      self::TYPE_PROVIDER => 'Поставщик',
    ];
  }

  public function behaviors()
  {
    return array(
      'dateFilterBehavior' => array(
        'class' => 'DateFilterBehavior',
        'attribute' => 'updated_at',
      )
    );
  }

  public function rules()
  {
    return array(
      array('visible, type', 'numerical', 'integerOnly' => true),
      array('orgname, region, name, office_position, phone, email, comment', 'length', 'max' => 255),
      array('email', 'email'),
      array('domain, business, created_at, updated_at, file', 'safe'),
      array('id, orgname, domain, business, region, name, office_position, phone, email, comment, visible, created_at, updated_at', 'safe', 'on' => 'search'),
    );
  }

  public function defaultScope()
  {
    return array(
      'order' => 'updated_at DESC'
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'orgname' => 'Название компании',
      'domain' => 'Сайт',
      'business' => 'Направление деятельности',
      'region' => 'Регион',
      'name' => 'ФИО',
      'office_position' => 'Должность',
      'phone' => 'Телефон',
      'email' => 'Email',
      'comment' => 'Комментарии',
      'created_at' => 'Создано',
      'updated_at' => 'Обновлено',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id);
    $criteria->compare('orgname', $this->orgname, true);
    $criteria->compare('domain', $this->domain, true);
    $criteria->compare('business', $this->business, true);
    $criteria->compare('region', $this->region, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('office_position', $this->office_position, true);
    $criteria->compare('phone', $this->phone, true);
    $criteria->compare('email', $this->email, true);
    $criteria->compare('comment', $this->comment, true);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('created_at', $this->created_at, true);
    $criteria->compare('updated_at', $this->updated_at, true);

    return $criteria;
  }
}