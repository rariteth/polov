<?php
namespace argilla\modules\news\models;

use Yii, FActiveImage;
Yii::import('frontend.components.image.FActiveImage');
/**
 * @property integer $id
 * @property integer $parent

 * @property string $name
 * @property string $size
 * @property string $type
 * @property string $notice
 * @property integer $position
 */
class NewsImage extends FActiveImage
{
  protected $imageDir = 'f/news/';

  protected $availableTypes = ['pre', 'big'];

  public function tableName()
  {
    return '{{news_img}}';
  }
}