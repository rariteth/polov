<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\elasticSearch\similar\models;

use Yii, CMap, Exception;
use BackendActiveRecordTrait;

Yii::import('backend.components.db.traits.BackendActiveRecordTrait');

class BSimilarItem extends SimilarItem
{
  use BackendActiveRecordTrait;

  public function behaviors()
  {
    return CMap::mergeArray(parent::behaviors(), [
      'jsonFieldBehavior' => ['class' => 'backend.models.behaviors.JsonFieldBehavior', 'field' => 'value'
      ]]);
  }

  public function rules()
  {
    return [
      ['parent, parameter, field_type, data_type, condition_type', 'required'],
      ['name', 'length', 'max' => 255],
      //['value', 'length', 'max' => 255],
      ['boost, visible', 'numerical'],
      ['value_type', 'length', 'max' => 3],
      ['data_type', 'default', 'value' => 'integer'],
      ['eval_code', 'checkEvalCode']
    ];
  }

  public function defaultScope()
  {
    return [
      'order' => 'IF(condition_type="should", 1, 0), boost DESC'
    ];
  }

  public function attributeLabels()
  {
    return array_merge(parent::attributeLabels(), [
      'value' => 'Значение',
      'value_type' => 'Объединять значение по'
    ]);
  }

  protected function getSearchParams()
  {
    return ['pagination' => false];
  }

  public function checkEvalCode()
  {
    if( !empty($this->eval_code) )
    {
      try
      {
        $daoProduct = new \DaoProduct();
        $testProduct = $daoProduct->getProductByAttributes([]);
        $result = \argilla\elasticSearch\common\components\ESHelper::evalExpression($this->eval_code, ['value' => 1, 'product' => $testProduct]);
        if( $result === null )
          $this->addError('eval_code', 'Поле должно содежать return');
      }
      catch(Exception $e)
      {
        $this->addError('eval_code', $e->getMessage());
      }
    }

    return true;
  }
}