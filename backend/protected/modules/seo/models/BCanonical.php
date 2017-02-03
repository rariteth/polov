<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('backend.components.db.traits.BackendActiveRecordTrait');
/**
 * Class BCanonical
 */
class BCanonical extends Canonical
{
  use BackendActiveRecordTrait{
    BackendActiveRecordTrait::attributeLabels as attributeLabelsTrait;
  }

  public function tableName()
  {
    return '{{seo_canonical}}';
  }

  public function rules()
  {
    return [
      ['url_mask, canonical', 'required'],
      ['url_mask', 'unique'],
      ['canonical', 'length', 'max' => 255],
      ['regular_expression, visible', 'numerical', 'integerOnly' => true]
    ];
  }

  public function beforeValidate()
  {
    if( !preg_match('/^#.*#$/', $this->url_mask) )
      $this->url_mask = Utils::getRelativeUrl($this->url_mask);

    $this->canonical = Utils::getRelativeUrl('/'.ltrim($this->canonical, '/'));

    return parent::beforeValidate();
  }

  public function attributeLabels()
  {
    return CMap::mergeArray($this->attributeLabelsTrait(), [
      'url_mask' => 'Маска',
      'canonical' => 'Канонический url',
      'regular_expression' => 'Регулярное выражение'
    ]);
  }

}