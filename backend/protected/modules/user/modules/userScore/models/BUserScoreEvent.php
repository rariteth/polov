<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2015 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BUserScoreEvent model(string $class = __CLASS__)
 *
 * @property string $id
 * @property string $name
 * @property integer $scores
 * @property string $description
 * @property integer $visible
 */
class BUserScoreEvent extends BActiveRecord
{
  const EVENT_INVITE_FROM = 1;

  const EVENT_INVITE_TO = 2;

  public function rules()
  {
    return array(
      array('name, scores', 'required'),
      array('scores, visible', 'numerical', 'integerOnly' => true),
      array('name, description', 'length', 'max' => 255),
      array('id, name, scores, visible', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'name' => 'Название',
      'scores' => 'Очки',
      'visible' => 'Вид',
      'description' => 'Описание'
    ));
  }

  /**
   * @param $id
   *
   * @return BUserScoreEvent
   * @throws ModelNotCreateException
   */
  public function getEvent($id)
  {
    if( $event = self::findByPk($id) )
      return $event;

    throw new ModelNotCreateException(__CLASS__);
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('id', $this->id, true);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('scores', $this->scores);
    $criteria->compare('visible', $this->visible);

    return $criteria;
  }
}