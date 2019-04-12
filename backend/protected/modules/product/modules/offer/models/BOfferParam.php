<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package backend.modules.product.models
 * @method static BOfferParam model(string $class = __CLASS__)
 * @property integer $id
 * @property integer $param_id
 * @property integer $offer_id
 * @property integer $variant_id
 * @property string $value
 * @property BProductParamName $param
 * @property BProductParamVariant $variant
 */
class BOfferParam extends BActiveRecord
{
  public function tableName()
  {
    return '{{product_offer_param}}';
  }

  public function rules()
  {
    return array(
      array('param_id, offer_id', 'required'),
      array('param_id, offer_id', 'length', 'max' => 10),
      array('variant_id, value', 'safe'),
    );
  }

  public function relations()
  {
    return array(
      'param' => array(self::BELONGS_TO, 'BProductParamName', 'param_id'),
      'variant' => array(self::BELONGS_TO, 'BProductParamVariant', 'variant_id'),
    );
  }


  public function saveParameters(BOffer $offer, array $parameters)
  {
    $types = BProductParamName::model()->getParameterTypes(array_keys($parameters));
    $savedIds = array();

    foreach($parameters as $id => $param)
    {
      $param['value'] = !is_array($param['value']) ? array($param['value']) : $param['value'];

      foreach($param['value'] as $value)
      {
        if( $value === '' )
          continue;

        $attributes = array(
          'param_id' => $id,
          'offer_id' => $offer->id,
          'variant_id' => $this->getVariantId($id, $value, $types),
          'value' => $value,
        );

        $model = $this->saveParameter($attributes);
        $savedIds[] = $model->id;
      }
    }

    $this->deleteOfferParameters($offer, $savedIds);
  }

  /**
   * @param $id
   * @param $value
   * @param array $types
   *
   * @return null
   */
  protected function getVariantId($id, $value, array $types)
  {
    // из-за ограничения по внешним ключам записываем id варианта и текстовое значение
    // в разные столбцы таблицы параметров
    return !in_array($types[$id], array('text', 'slider')) ? $value : null;
  }

  /**
   * @param array $attributes
   *
   * @return BOfferParam
   * @throws CHttpException
   */
  protected function saveParameter(array $attributes)
  {
    if( !$model = $this->findByAttributes(Arr::extract($attributes, array('param_id', 'offer_id', 'variant_id'))) )
    {
      $model = new self();
    }

    $model->setAttributes($attributes);
    $model->value = !isset($attributes['variant_id']) ? $attributes['value'] : null;

    if( !$model->save() )
    {
      throw new CHttpException(500, 'Не удается сохранить параметры продукта');
    }

    return $model;
  }

  /**
   * @param BOffer $offer
   * @param array $savedIds
   */
  protected function deleteOfferParameters(BOffer $offer, array $savedIds)
  {
    $criteria = new CDbCriteria();
    $criteria->compare('offer_id', $offer->id);
    $criteria->addNotInCondition('id', $savedIds);
    $this->deleteAll($criteria);
  }
}