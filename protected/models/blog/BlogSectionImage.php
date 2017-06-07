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
class BlogSectionImage extends FActiveImage
{
  protected $imageDir = 'f/blog/blogsection/';

  protected $availableTypes = ['pre','big', 'origin'];

  public function tableName()
  {
    return '{{blog_section_img}}';
  }
}