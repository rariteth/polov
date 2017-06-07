<?php
/**
 * @method static BNewsSection model(string $class = __CLASS__)
 *
 * @property string  $id
 * @property integer $position
 * @property string  $url
 * @property string  $name
 * @property string  $notice
 * @property string  $img
 * @property integer $visible

 * @property BBlogPost[]  $posts
 */
class BBlogSection extends BActiveRecord
{
  public function tableName()
  {
    return '{{blog_section}}';
  }

  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => "blog_section_img",
      ],
    ];
  }

  public function rules()
  {
      return [
        ['url, name', 'required'],
        ['url', 'unique'],
        ['url', 'length', 'max' => 255],
  
        ['visible', 'length', 'max' => 1],
        ['position, visible', 'numerical', 'integerOnly' => true],
        ['position, url, name, notice', 'safe'],
      ];
  }

  public function relations()
  {
    return [
      'posts' => [self::HAS_MANY, 'BBlogPosts', 'section'],
    ];
  }

  public function getImageTypes()
  {
    return [
      'icon' => 'Иконка',
      'main' => 'Основное',
    ];
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria = new CDbCriteria;
    $criteria->compare('visible', $this->visible);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }
}