<?php
class ProductOfferParameterBehavior extends CModelBehavior
{
  /**
   * @var array
   */
  protected $parameters;

  public function initParameters()
  {
    if( !isset($this->parameters) )
    {
      $this->parameters = [];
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
    $criteria->select = 't.*, name.name AS param_name, name.key AS `key`, variant.name AS variant_name, variant.position AS position, variant.notice AS notice';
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

  public function getParameter()
  {
    return Arr::reset($this->getParameters());
  }

  public function getParameterById($parameterId)
  {
    if( !isset($this->parameters) )
      $this->initParameters();

    return Arr::get($this->parameters, $parameterId);
  }

  public function getParameterByKey($key)
  {
    foreach($this->getParameters() as $parameter)
    {
      if( $parameter['key'] == $key )
        return $parameter;
    }

    return null;
  }

  public function convertToCollectionParameters(array $parameters)
  {
    $collectionParameters = [];
    foreach($parameters as $parameter)
    {
      $collectionParameters[] = new FCollectionCustomParameter($parameter['param_name'], $parameter['variant_name'], 'ProductOfferParam', $parameter['id']);
    }

    return $collectionParameters;
  }
}
