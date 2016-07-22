<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.news
 *
 * @method static News model(string $class = __CLASS__)
 * @method News main()
 *
 * @property string  $id
 * @property integer $section_id
 * @property integer $position
 * @property string  $url
 * @property string  $visible
 * @property string  $date
 * @property string  $notice
 * @property string  $name
 * @property string  $content
 * @property string  $img
 *
 * @property NewsSection $section
 * @property ProductPartition $partition
 *
 * @mixin ActiveImageBehavior
 */
class News extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      //'imagesBehavior' => array('class' => 'ActiveImageBehavior', 'imageClass' => 'NewsImage'),
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'news', 'defaultImage' => '/i/default.png'),
    );
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return array(
      'condition' => $alias.'.visible=1',
      'order' => $alias.'.date DESC, '.$alias.'.position ASC',
    );
  }

  public function scopes()
  {
    $alias = $this->getTableAlias();

    return array(
      'main' => array(
        'condition' => $alias.'.main=1',
        'limit' => 1
      )
    );
  }

  public function relations()
  {
    return array(
      'section' => array(self::BELONGS_TO, 'NewsSection', 'section_id'),
      'partition' => array(self::BELONGS_TO, 'ProductPartition', 'partition_id'),
    );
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

  /**
   * @param string $format
   *
   * @return string
   */
  public function getFormatDateYii($format = 'dd.MM.y, eeee')
  {
    return Yii::app()->locale->dateFormatter->format($format, DateTime::createFromFormat('Y-m-d', $this->date)->getTimestamp());
  }

  /**
   * @param bool $absolute
   *
   * @return string
   */
  public function getUrl($absolute = false)
  {
    return $absolute ? Yii::app()->createAbsoluteUrl('news/one', array('partition' => $this->partition->url, 'section' => $this->section->url, 'url' => $this->url)) : Yii::app()->createUrl('news/one', array('partition' => $this->partition->url, 'section' => $this->section->url, 'url' => $this->url));
  }
}