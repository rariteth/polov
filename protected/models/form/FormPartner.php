<?php
/**
 * @method static FormPartner model(string $class = __CLASS__)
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
 */
class FormPartner extends FActiveRecord
{
  public function tableName()
  {
    return '{{form_partner}}';
  }

  public function rules()
  {
    return [
      ['email, phone', 'required'],
      ['email', 'email'],
      ['orgname, name, region, office_position', 'length', 'max' => 255],
      ['orgname, domain, business, region, name, office_position, comment', 'safe'],
      ['visible', 'numerical', 'integerOnly' => true],
    ];
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'orgname' => 'Название компании',
      'domain' => 'Сайт',
      'business' => 'Направление деятельности',
      'region' => 'Регион',
      'name' => 'ФИО',
      'office_position' => 'Должность',
      'phone' => 'Телефон',
      'email' => 'Email',
      'comment' => 'Комментарии',
    ]);
  }

  public function behaviors()
  {
    return [
      'CTimestampBehavior' => [
        'class' => 'zii.behaviors.CTimestampBehavior',
        'createAttribute' => 'created_at',
        'updateAttribute' => 'updated_at',
      ],
    ];
  }
}