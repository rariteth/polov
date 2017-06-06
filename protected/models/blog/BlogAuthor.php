<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 * @property string $name
 * @property string $department
 *
 * @property FActiveImage $image
 */
class BlogAuthor extends FActiveRecord
{
  public function tableName()
  {
    return '{{blog_author}}';
  }

  public function behaviors()
  {
    return [
      'imageBehavior' => [
        'class' => 'SingleImageBehavior',
        'path' => 'blog/blogauthor',
        'types' => ['pre']
      ],
    ];
  }

  public function relations()
  {
    return [
      'posts' => [self::HAS_MANY, 'BlogPost', 'author_id']
    ];
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);
    return [
      'condition' => "{$alias}.visible = 1",
    ];
  }
}