<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
use argilla\filter\components\storage\SessionStateStorage;
use argilla\filter\components\count\ElasticFilterCounter;
/**
 * Class ProductSelectionBehavior
 * @property Filter $filter
 * @property ProductController $owner
 */
class ProductSelectionBehavior extends SBehavior
{
  /** @var \argilla\filter\components\Filter */
  protected $selection;

  /**
   * @param string $filerKey
   *
   * @return \argilla\filter\components\Filter
   * @throws Http404Exception
   */
  public function getSelection($filerKey = 'selection')
  {
    if( is_null($this->selection) )
      $this->createSelection($filerKey);

    return $this->selection;
  }

  /**
   * @return CDbCriteria
   */
  public function getSelectionCriteria()
  {
    $criteria = new CDbCriteria();
    $criteria->compare('a.section_id', SiteHelper::BIKE_SECTION_ID);

    return $criteria;
  }


  /**
   * @param null $filerKey
   *
   * @throws Http404Exception
   */
  private function createSelection($filerKey = null)
  {
    Yii::app()->filter->changeStorageType('session');
    $this->selection = Yii::app()->filter->createByGroups(['selection'], $filerKey);
    $this->selection->apply($this->getSelectionCriteria(), null);
  }
}