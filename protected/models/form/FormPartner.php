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
 * @property integer $type
 * @property string $file
 */
class FormPartner extends FActiveRecord
{
  const TYPE_PARTNER = 1;

  const TYPE_PROVIDER = 2;

  public $upload;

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
      ['orgname, domain, business, region, name, office_position, comment, file', 'safe'],
      ['visible, type', 'numerical', 'integerOnly' => true],
      ['upload', 'file', 'allowEmpty' => true, 'types' => 'pdf, xls, xlsx, doc, docx, png, jpg, jpeg, odt, ppt, pptx'],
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
      'upload' => 'Презентация компании',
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

  protected function beforeValidate()
  {
    if(!parent::beforeValidate())
      return false;
    $this->upload = CUploadedFile::getInstance($this, 'upload');
    return true;
  }


  protected function beforeSave()
  {
    if(!parent::beforeSave())
      return false;
    if($this->upload instanceof CUploadedFile) {
      $path = '/f/upload/forms';
      $dir = Yii::getPathOfAlias('webroot'). $path;
      $name =  uniqid() . '.' . $this->upload->extensionName;
      if(!is_writeable($dir))
        CFileHelper::createDirectory($dir, null, true);
      $this->file = $path . '/' . $name;
      $this->upload->saveAs($dir . '/' . $name);
    }
    return true;
  }
}