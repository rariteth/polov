<?php
/**
 * @property integer $id
 * @property integer $parent

 * @property string $name
 * @property string $size
 * @property string $type
 * @property string $notice
 * @property integer $position
 *
 */
class BlogPostImage extends FActiveImage
{
  protected $imageDir = 'f/blog/blogpost/';

  protected $availableTypes = ['pre','big', 'origin'];

  public function tableName()
  {
    return '{{blog_post_img}}';
  }
}