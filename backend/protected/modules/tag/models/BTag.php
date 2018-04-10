<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 */

/**
 * Class BTag
 *
 * @property integer $id
 * @property string $name
 * @property string $url
 * @property string $group
 * @property string $small_filter
 * @mixin TagFromFilterBehavior
 */
class BTag extends BActiveRecord
{
  public function behaviors()
  {
    return [
      'tagFromFilter' => 'backend.modules.tag.behaviors.TagFromFilterBehavior'
    ];
  }

  public function rules()
  {
    return array(
      array('name, url', 'filter', 'filter' => array(Yii::app()->format, 'trim')),
      array('name, url', 'unique'),
      array('name, group, url', 'required'),
      array('name, group, url, header', 'length', 'max' => 255),
      array('visible, catalog_visible, selection_visible, small_filter', 'numerical', 'integerOnly' => true),
      array('id, name, group', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Тег',
      'group' => 'Группа',
      'catalog_visible' => 'Отображать в каталоге',
      'selection_visible' => 'Отображать в подборе',
      'small_filter' => 'Упрощенный фильтр',
      'header' => 'Заголовок'
    ));
  }

  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('url', $this->url, true);
    $criteria->compare('`group`', $this->group, true);

    return $criteria;
  }
}