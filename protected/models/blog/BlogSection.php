<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 *
 * @property string  $id
 * @property integer $position
 * @property string  $url
 * @property string  $name
 * @property string  $notice
 * @property string  $img
 * @property integer $visible
 *
 * @property BlogPost[] $posts
 * @property integer $postsCount
 *
 * @mixin ActiveImageBehavior
 * @method static News model(string $class = __CLASS__)
 */

class BlogSection extends FActiveRecord
{
  public function tableName()
  {
    return '{{blog_section}}';
  }

  public function behaviors()
  {
    return [
      'imagesBehavior' => ['class' => 'ActiveImageBehavior', 'imageClass' => 'BlogSectionImage'],
    ];
  }


  public function relations()
  {
    return [
      'posts' => [self::HAS_MANY, 'BlogPost', 'section_id'],
      'postsCount' => [self::STAT, 'BlogPost', 'section_id', 'condition' => 't.visible = :published', 'params' => [':published' => BlogPost::STATUS_PUBLISHED]],
    ];
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => "{$alias}.visible = 1",
      'order' => "{$alias}.position DESC",
    ];
  }

  public function getUrl($absolute = false)
  {
    return $absolute ? Yii::app()->createAbsoluteUrl('blog/section', ['url' => $this->url]) : Yii::app()->createUrl('blog/section', ['url' => $this->url]);
  }
}