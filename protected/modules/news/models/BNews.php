<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\modules\news\models;

use BackendActiveRecordTrait;
use Yii, CDbCriteria, CMap;
use DateFilterBehavior, UploadBehavior;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');
/**
 * Class BNews
 * @method static BNews model(string $class = __CLASS__)
 *
 * @mixin UploadBehavior
 * @mixin DateFilterBehavior
 * @mixin BackendActiveRecordTrait
 */
class BNews extends News
{
  use BackendActiveRecordTrait;

  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'ext.upload.components.UploadBehavior',
        'validAttributes' => "img, news_img"
      ],
      'dateFilterBehavior' => [
        'class' => 'backend.models.behaviors.DateFilterBehavior',
        'attribute' => 'date',
        'defaultNow' => true
      ],
      'FilterListBehavior' => 'backend.modules.filter.components.FilterListBehavior'
    ];
  }

  public function relations()
  {
    return array(
      'section' => array(self::BELONGS_TO, \argilla\modules\news\models\BNewsSection::class, 'section_id'),
    );
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('section_id', $this->section_id);
    $criteria->compare('visible', $this->visible);
    $criteria->compare('main', $this->main);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }

  public function getImageTypes()
  {
    return [
      'main' => 'Основное',
    ];
  }
}