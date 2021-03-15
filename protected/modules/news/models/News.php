<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\news\models;

use DateTime;
use SingleImageBehavior;
use Yii, SActiveRecord;
use AssociationBehavior;

Yii::import('share.components.SActiveRecord');
Yii::import('frontend.models.behaviors.AssociationBehavior');

/**
 * Class News
 * @method static News model(string $class = __CLASS__)
 * @method News main()
 * @method News visible()
 * @method News sort()
 * @method News limit($limit)
 *
 * @property string $id
 * @property integer $section_id
 * @property integer $position
 * @property string $url
 * @property string $visible
 * @property string $date
 * @property string $notice
 * @property string $name
 * @property string $subcaption
 * @property string $content
 * @property string $img
 *
 * @property NewsSection $section
 *
 * @mixin SingleImageBehavior
 * @mixin AssociationBehavior
 */
class News extends SActiveRecord
{
  public function behaviors()
  {
    return [
      'imageBehavior' => [
        'class' => 'frontend.models.behaviors.SingleImageBehavior',
        'path' => 'news',
        'types' => array('pre', 'big'),
        'defaultImage' => '/i/news-zaglushka.jpg',
        'useDefaultImage' => true
      ],
      'associationBehavior' => ['class' => AssociationBehavior::class],
    ];
  }

  public function rules()
  {
    return [
      ['url, section_id, date', 'required'],
      ['url', 'unique'],

      ['section_id, position, visible', 'numerical', 'integerOnly' => true],

      ['url', 'length', 'max' => 255],
      ['subcaption', 'length', 'max' => 1024],
      ['visible, main', 'length', 'max' => 1],

      ['position, section_id, date, name, url, notice, content, visible', 'safe'],
    ];
  }

  public function scopes()
  {
    $alias = $this->getTableAlias();

    return [
      'visible' => [
        'condition' => $alias.'.visible=1',
      ],
      'main' => [
        'condition' => $alias.'.main = 1',
      ],
      'sort' => [
        'order' => $alias.'.date DESC, '.$alias.'.position ASC',
      ]
    ];
  }

  public function relations()
  {
    return [
      'section' => [self::BELONGS_TO, NewsSection::class, 'section_id', 'scopes' => ['visible']],
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'subcaption' => 'Подзаголовок',
      'news_img' => 'Изображения',
    ]);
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
    return $absolute ? Yii::app()->createAbsoluteUrl('news/one', ['section' => $this->section->url, 'url' => $this->url]) : Yii::app()->createUrl('news/one', ['section' => $this->section->url, 'url' => $this->url]);
  }
}