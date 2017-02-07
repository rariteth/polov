<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.behaviors
 * @property ProductOffer $owner
 */
class ProductOfferParametersBehavior extends CModelBehavior
{
  /**
   * @var array
   */
  protected $parameters;

  public function initParameters()
  {
    if( !isset($this->parameters) )
    {
      foreach($this->buildParameters(array($this->owner->id)) as $parameter)
      {
        $this->addParameter($parameter);
      }
    }
  }

  public function addParameter($parameter)
  {
    if( !isset($this->parameters) )
      $this->parameters = array();

    $this->parameters[$parameter['param_id']] = $parameter;
  }

  public function buildParameters(array $offerIds)
  {
    $join = array(
      'JOIN '.ProductParameterName::table().' AS name ON name.id = t.param_id',
      'LEFT OUTER JOIN '.ProductParameterVariant::table().' AS variant ON variant.id = t.variant_id',
    );

    $criteria = new CDbCriteria();
    $criteria->select = 't.*, name.name AS param_name, variant.name AS variant_name, variant.position AS position';
    $criteria->addInCondition('offer_id', $offerIds);
    $criteria->join = implode(' ', $join);

    $command = Yii::app()->db->commandBuilder->createFindCommand(ProductOfferParam::model()->tableName(), $criteria);

    return $command->queryAll();
  }

  public function getParameters()
  {
    if( !isset($this->parameters) )
      $this->initParameters();

    return $this->parameters;
  }

  public function getParameter($parameterId)
  {
    if( !isset($this->parameters) )
      $this->initParameters();

    return Arr::get($this->parameters, $parameterId);
  }

  public function getOfferNameArray()
  {
    $name = array();

    if( $sizeProducerBike = Arr::get($this->getParameter(ProductOfferParam::SIZE_UNIVERSAL_BIKES_OFFER), 'variant_name') )
    {
      $name[0] = $sizeProducerBike;
    }

    if( $producerName = Arr::get($this->getParameter(ProductOfferParam::SIZE_PRODUCER_BIKES_OFFER), 'variant_name') )
    {
      if( empty($name[0]) )
      {
        $name[0] = $producerName;
      }
      else
      {
        $name[2] = $producerName;
      }
    }

    if( !empty($name[0]) )
    {
      $heightFrom = Arr::get($this->getParameter(ProductOfferParam::HEIGHT_FROM_BIKES_OFFER), 'value');
      $heightTo = Arr::get($this->getParameter(ProductOfferParam::HEIGHT_TO_BIKES_OFFER), 'value');
      if( !empty($heightFrom) && !empty($heightTo) )
      {
        $name[1] = $heightFrom.' - '.$heightTo;
      }
    }

    if( $sizeProducerActiveRest = Arr::get($this->getParameter(ProductOfferParam::SIZE_PRODUCER_ACTIVE_REST), 'variant_name') )
    {
      $name[0] = $sizeProducerActiveRest;
    }

    if( $producerName = Arr::get($this->getParameter(ProductOfferParam::SIZE_UNIVERSAL_ACTIVE_REST), 'variant_name') )
    {
      if( empty($name[0]) )
      {
        $name[0] = $producerName;
      }
      else if( empty($name[2]) )
      {
        $name[2] = $producerName;
      }
    }

    if( $sizeProducerClothesAndRest = Arr::get($this->getParameter(ProductOfferParam::SIZE_PRODUCER_CLOTHES_AND_REST), 'variant_name') )
    {
      $name[0] = $sizeProducerClothesAndRest;
    }

    if( $producerName = Arr::get($this->getParameter(ProductOfferParam::SIZE_UNIVERSAL_CLOTHES_AND_REST), 'variant_name') )
    {
      if( empty($name[0]) )
      {
        $name[0] = $producerName;
      }
      else if( empty($name[2]) )
      {
        $name[2] = $producerName;
      }
    }

    if( isset($name[2]) && $name[2] == $name[0] )
      unset($name[2]);

    return $name;
  }
}
