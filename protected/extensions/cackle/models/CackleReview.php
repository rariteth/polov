<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class CackleReview
 * @property string $id
 * @property string $url
 * @property string $channel
 * @property string $dignity
 * @property string $lack
 * @property string $comment
 * @property string $date
 * @property string $author
 * @property string $email
 * @property string $avatar
 * @property string $ip
 * @property string $status
 * @property integer $stars
 * @property integer $like
 * @property integer $dislike
 * @property integer $recommended
 * @property integer $modified
 */
class CackleReview extends CActiveRecord
{
  const STATUS_APPROVED = 'approved';

  public static function model($className = __CLASS__)
  {
    return parent::model(get_called_class());
  }

  public function tableName()
  {
    return '{{'.Utils::toSnakeCase(get_class($this)).'}}';
  }

  public function rules()
  {
    return array(
      array('channel', 'required'),
      array('stars, modified, like, dislike, recommended', 'numerical', 'integerOnly' => true),
      array('author, email, avatar, avatar, status, ip', 'length', 'max' => 255),
      array('date, comment, dignity, lack, comment', 'safe'),
    );
  }

  public function getReviewsByChannel($channel)
  {
    return $this->findAllByAttributes(array('channel' => $channel, 'status' => self::STATUS_APPROVED));
  }
}