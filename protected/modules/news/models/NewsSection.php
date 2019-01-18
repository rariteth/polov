<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.news
 */
namespace argilla\modules\news\models;

use Yii, FActiveRecord;
Yii::import('frontend.components.ar.FActiveRecord');
/**
 * Class NewsSection
 *
 * @method static NewsSection model(string $class = __CLASS__)
 *
 * @property string  $id
 * @property integer $position
 * @property string  $url
 * @property string  $name
 * @property string  $notice
 * @property string  $img
 * @property integer $visible
 *
 * @property News[]  $news
 */
class NewsSection extends FActiveRecord
{
  const ID_NEWS = 1;

  const ID_ARTICLE = 2;

  const ID_REVIEW = 3;

  public function defaultScope()
  {
    return array(
      'condition' => 'visible = 1'
    );
  }

  public function tableName()
  {
    return '{{news_section}}';
  }

  public function relations()
  {
    return array(
      'news' => array(self::HAS_MANY, News::class, 'section_id',
        'condition' => 'news.visible = 1',
        'order' => 'news.date DESC',
      ),
    );
  }
}