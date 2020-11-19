<?php

namespace argilla\modules\project\models;

use FActiveImage;/**
 * @property integer $id
 * @property integer $parent
 * @property string $name
 * @property string $size
 * @property string $type
 * @property string $notice
 * @property integer $position
 * @property string $filter
 * @method static ProjectImage model(string $class = __CLASS__)
 */
class ProjectImage extends FActiveImage
{
  protected $imageDir = 'f/project/';

  protected $defaultImage = '/i/default.png';

  protected $availableTypes = array('pre','big', 'small');

  public function tableName()
  {
    return '{{project_img}}';
  }
}