<?php
/**
 *
 * @property integer $id
 * @property integer $parent
 * @property string $position
 * @property string $type
 * @property string $name
 * @property string $notice
 * @property string $video
 *
 * @property Product $product
 *
 */
class ProductVideo extends FActiveRecord
{
  /** @var  ID видео на хостинге */
  private $videoId;

  public function relations()
  {
    return [
      'product' => [self::BELONGS_TO, 'Product', 'parent'],
    ];
  }

  public function getVideoId()
  {
    if($this->videoId === null && !empty($this->video))
    {
      $regexp = '/^.*((youtu.be\/)|(v\/)|(\/u\/\w\/)|(embed\/)|(watch\?))\??v?=?([^#\&\?]*).*/';
      preg_match($regexp, $this->video, $matches);
      $id = $matches[7];
      $this->videoId = empty($id) ? false : $id;

    }
    return $this->videoId;
  }
  public function getScreenshoot($quality = 'default')
  {
    $id = $this->getVideoId();
    if($id)
    {
      switch($quality)
      {
        case 'default' :
          $scrUrl = "http://img.youtube.com/vi/{$id}/default.jpg";
          break;
        case 'hqdefault' :
          $scrUrl = "http://img.youtube.com/vi/{$id}/hqdefault.jpg";
          break;
        case 'mqdefault' :
          $scrUrl = "http://img.youtube.com/vi/{$id}/mqdefault.jpg";
          break;
        case 'maxresdefault' :
          $scrUrl = "http://img.youtube.com/vi/{$id}/maxresdefault.jpg";
          break;
        default :
          $scrUrl = "http://img.youtube.com/vi/{$id}/default.jpg";
          break;
      }
      return $scrUrl;
    }
  }
}