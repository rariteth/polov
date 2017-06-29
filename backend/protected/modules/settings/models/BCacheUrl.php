<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * @method static BCacheUrl model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property string $url
 */
class BCacheUrl extends BActiveRecord
{
  public function rules()
  {
    return array(
      array('url', 'length', 'max' => 255),
      array('url', 'safe', 'on' => 'search'),
    );
  }

  public function attributeLabels()
  {
    return CMap::mergeArray(parent::attributeLabels(), array(
      'url' => 'Url',
    ));
  }

  /**
  * @param CDbCriteria $criteria
  *
  * @return CDbCriteria
  */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('url', $this->url, true);

    return $criteria;
  }
}