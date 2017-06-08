<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @method static BlogPost model(string $class = __CLASS__)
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
 * @property string  $template
 * @property string  $img
 * @property string  $size
 * @property integer $views
 * @property string  $meta_title
 * @property string  $meta_description
 * @property integer $time_read
 *
 * @property BlogAuthor $author
 * @property BlogAuthor $redactor
 * @property BlogSection $section
 *
 *
 * @mixin ActiveImageBehavior
 */

class BlogPost extends FActiveRecord
{
  const STATUS_UNPUBLISHED = 0;

  const STATUS_DRAFT = 5;

  const STATUS_PUBLISHED = 10;

  public function tableName()
  {
    return '{{blog_post}}';
  }

  public function behaviors()
  {
    return [
      'imagesBehavior' => ['class' => 'ActiveImageBehavior', 'imageClass' => 'BlogPostImage'],
    ];
  }

  public function relations()
  {
    return [
      'section' => [self::BELONGS_TO, 'BlogSection', 'section_id'],
      'author' => [self::BELONGS_TO, 'BlogAuthor', 'author_id'],
      'redactor' => [self::BELONGS_TO, 'BlogAuthor', 'redactor_id'],
    ];
  }

  public function scopes()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'default' => [
        'condition' => "$alias.visible != :unpublished",
        'order' => "$alias.date DESC",
        'params' => [':unpublished' => static::STATUS_UNPUBLISHED],
      ]
    ];
  }

  /**
   * @return array
   */
  public function rules()
  {
    return [
      ['views', 'safe'],
    ];
  }

  public function viewed()
  {
    $this->views++;
    $this->save();
  }

  /**
   * @param string $format
   *
   * @return string
   */
  public function getFormatDate($format = 'd.m.Y')
  {
    return DateTime::createFromFormat('Y-m-d', $this->date)->format($format);
  }

  public function getUrl($absulute = false)
  {
    return $absulute ? Yii::app()->createAbsoluteUrl('blog/post', ['url' => $this->url]) : Yii::app()->createUrl('blog/post', ['url' => $this->url]);
  }

  public function getMetaTitle()
  {
    return empty($this->meta_title) ? trim(strip_tags($this->name)) : $this->meta_title;
  }

  public function getMetaDescription()
  {
    return empty($this->meta_description) ? trim(strip_tags($this->notice)) : $this->meta_description;
  }

  public function getMetaImg()
  {
    $images = $this->getImages('meta');
    $images = empty($images) ? $this->getImages('main') : $images;

    /** @var FActiveImage $image */
    $image = Arr::reset($images);
    return $image instanceof FActiveImage ? $image->getAbsolutePath() : null;
  }
}