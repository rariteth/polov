<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.models.product.behaviors
 *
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
        $this->addParameter($parameter);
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
    $criteria->select = 't.*, name.name AS param_name, variant.name AS variant_name';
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

  public function getOfferName()
  {
    $name = Arr::get($this->getParameter(ProductOfferParam::SIZE_UNIVERSAL), 'variant_name');

    if( $parameter = $this->getParameter(ProductOfferParam::SIZE_PRODUCER) )
      $name .= ' ('.$parameter['variant_name'].')';

    return $name;
  }
}
