<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\modules\news\models;

use BackendActiveRecordTrait;
use Yii, CDbCriteria;

/**
 * Class BNewsSection
 * @method static BNewsSection model(string $class = __CLASS__)
 *
 * @mixin BackendActiveRecordTrait
 */
class BNewsSection extends NewsSection
{
  use BackendActiveRecordTrait;

  const ID_NEWS = 1;

  const ID_ARTICLE = 2;

  const ID_REVIEW = 3;

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria = new CDbCriteria;
    $criteria->compare('visible', $this->visible);
    $criteria->compare('name', $this->name, true);

    return $criteria;
  }
}