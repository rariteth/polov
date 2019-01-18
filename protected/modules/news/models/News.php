<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.news
 */
namespace argilla\modules\news\models;
use DateTime;
use ProductPartition;
use SingleImageBehavior;
use Yii, FActiveRecord;
Yii::import('frontend.components.ar.FActiveRecord');
/**
 * Class News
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
 * @property string  $subcaption
 * @property string  $content
 * @property string  $img
 *
 * @property NewsSection $section
 * @property ProductPartition $partition
 *
 * @mixin SingleImageBehavior
 */
class News extends FActiveRecord
{
  public function behaviors()
  {
    return array(
      'imageBehavior' => array('class' => 'SingleImageBehavior', 'path' => 'news', 'defaultImage' => '/i/default.png', ),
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
      'section' => array(self::BELONGS_TO, NewsSection::class, 'section_id'),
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
    return $absolute ? Yii::app()->createAbsoluteUrl('news/one', array('section' => $this->section->url, 'url' => $this->url)) : Yii::app()->createUrl('news/one', array('section' => $this->section->url, 'url' => $this->url));
  }
}