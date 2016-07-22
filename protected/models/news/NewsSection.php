<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.news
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
      'news' => array(self::HAS_MANY, 'News', 'section_id',
        'condition' => 'news.visible = 1',
        'order' => 'news.date DESC',
      ),
    );
  }

  /**
   * @param $partitionId
   *
   * @return NewsSection[]
   */
  public function findByPartition($partitionId)
  {
    $criteria = new CDbCriteria();
    $criteria->select = 'section_id';
    $criteria->compare('partition_id', $partitionId);
    $criteria->compare('visible', 1);

    $command = Yii::app()->db->commandBuilder->createFindCommand(News::model()->tableName(), $criteria);
    return self::model()->findAllByPk($command->queryColumn());
  }
}