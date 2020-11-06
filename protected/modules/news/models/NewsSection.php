<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\news\models;

use Yii, SActiveRecord;

Yii::import('share.components.SActiveRecord');
/**
 * Class NewsSection
 * @method static NewsSection model(string $class = __CLASS__)
 * @method News visible()
 * @method News sort()
 * @method News limit($limit)
 *
 * @property string $id
 * @property integer $position
 * @property string $url
 * @property string $name
 * @property string $notice
 * @property string $img
 * @property integer $visible
 * @property News[] $news
 */
class NewsSection extends SActiveRecord
{
  const ID_NEWS = 1;

  const ID_ARTICLE = 2;

  const ID_REVIEW = 3;

  public function scopes()
  {
    $alias = $this->getTableAlias();

    return [
      'visible' => [
        'condition' => $alias.'.visible=1',
      ],
      'sort' => [
        'order' => $alias.'.position ASC',
      ]
    ];
  }

  public function rules()
  {
    return array(
      array('url, name', 'required'),
      array('url', 'unique'),
      array('url', 'length', 'max' => 255),

      array('visible', 'length', 'max' => 1),
      array('position, visible', 'numerical', 'integerOnly' => true),
      array('position, url, name, notice, img', 'safe'),
    );
  }

  public function relations()
  {
    return [
      'news' => [
        self::HAS_MANY, News::class, 'section_id', 'scopes' => ['visible', 'order']
      ],
    ];
  }

  public function getUrl()
  {
    return Yii::app()->createUrl('news/section', ['section' => $this->url]);
  }
}