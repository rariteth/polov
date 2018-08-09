<?php
/**
 *
 * @method static BNews model(string $class = __CLASS__)
 *
 * @property string  $id
 * @property integer $section_id
 * @property integer $position
 * @property string  $url
 * @property integer $visible
 * @property integer $main
 * @property string  $date
 * @property string  $notice
 * @property string  $name
 * @property string  $subcaption
 * @property string  $content
 * @property string  $img
 * @property integer $views
 * @property string  $meta_title
 * @property string  $meta_description
 * @property string  $time_read
 *
 * @property BBlogAuthor $author
 * @property BBlogAuthor $redactor
 * @property BBlogSection $section
 */
class BBlogPost extends BActiveRecord
{
  const STATUS_UNPUBLISHED = 0;

  const STATUS_DRAFT = 5;

  const STATUS_PUBLISHED = 10;

  public static function listStatus()
  {
    return [
      static::STATUS_UNPUBLISHED => 'Не опубликовано',
      static::STATUS_DRAFT => 'Черновик',
      static::STATUS_PUBLISHED => 'Опубликовано',
    ];
  }

  public function tableName()
  {
    return '{{blog_post}}';
  }

  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => "img, blog_post_img"
      ],
      'dateFilterBehavior' => [
        'class' => 'DateFilterBehavior',
        'attribute' => 'date',
        'defaultNow' => true
      ]
    ];
  }

  public function rules()
  {
    return [
      ['url, section_id', 'required'],
      ['url', 'unique'],

      ['section_id, position, visible, author_id', 'numerical', 'integerOnly' => true],

      ['url, subcaption, name', 'length', 'max' => 255],
      ['main', 'length', 'max' => 1],

      ['position, section_id, date, name, url, notice, content, visible, template, time_read, size, meta_title, meta_description', 'safe'],
    ];
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return [
      'order' => "{$alias}.date DESC",
    ];
  }

  public function relations()
  {
    return [
      'section' => [self::BELONGS_TO, 'BBlogSection', 'section_id'],
      'author' => [self::BELONGS_TO, 'BBlogAuthor', 'author_id'],
      'redactor' => [self::BELONGS_TO, 'BBlogAuthor', 'redactor_id'],
    ];
  }

  public function getImageTypes()
  {
    return [
      'preview' => 'Анонс',
      'main' => 'Основное',
      'meta' => 'Шаринг',
    ];
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('section_id', $this->section_id);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('main', $this->main);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), [
      'subcaption' => 'Подзаголовок',
      'blog_img' => 'Изображения',
      'author_id' => 'Автор',
      'time_read' => 'Время прочтения',
      'Resize' => 'Размер превью',
      'meta_title' => 'Заголовок шаринга',
      'meta_description' => 'Описание для шаринга',
    ]);
  }

  /*
  public static function listTemplate()
  {
    $list = ['' => 'Не задано'];
    $dir = Yii::getPathOfAlias('frontend.modules.blog.views.posts');
    $files = CFileHelper::findFiles($dir, [
      'fileTypes' => ['php'],
    ]);
    foreach($files as $file)
      $list[basename($file)] = basename($file);

    return $list;
  }
  */
}