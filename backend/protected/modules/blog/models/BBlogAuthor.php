<?php
/**
 *
 * @method static BNews model(string $class = __CLASS__)
 *
 * @property integer $id
 * @property integer $position
 * @property string $url
 * @property string $department
 * @property string $name
 * @property string $img
 * @property string $notice
 * @property integer $visible
 */
class BBlogAuthor extends BActiveRecord
{
  public function tableName()
  {
    return '{{blog_author}}';
  }

  public function behaviors()
  {
    return [
      'uploadBehavior' => [
        'class' => 'UploadBehavior',
        'validAttributes' => "img"
      ],
    ];
  }

  public function rules()
  {
    return [
      ['url', 'required'],
      ['url', 'unique'],

      ['position, visible', 'numerical', 'integerOnly' => true],

      ['url', 'length', 'max' => 255],
      ['visible', 'length', 'max' => 1],

      ['position, name, url, notice, departmnent, visible', 'safe'],
    ];
  }

  public function defaultScope()
  {
    $alias = $this->getTableAlias(false, false);

    return [
      'order' => "{$alias}.name DESC",
    ];
  }


  /**
   * @param CDbCriteria $criteria
   *
   * @return CDbCriteria
   */
  protected function getSearchCriteria(CDbCriteria $criteria)
  {
    $criteria->compare('visible', $this->visible);
    $criteria->compare('name', $this->name, true);
    $criteria->compare('department', $this->department, true);

    return $criteria;
  }
}