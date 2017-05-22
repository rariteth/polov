<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BRating model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $sysname
 * @property string $notice
 */
class BRating extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('sysname, notice', 'required'),
      array('sysname, notice', 'length', 'max' => 255),
      array('id, sysname, notice', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'sysname' => 'Системное название',
      'notice' => 'Описание',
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
    $criteria->compare('sysname', $this->sysname, true);
    $criteria->compare('notice', $this->notice, true);

    return $criteria;
  }
}