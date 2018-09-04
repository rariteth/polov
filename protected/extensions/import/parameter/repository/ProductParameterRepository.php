<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\import\parameter\repository;

use argilla\catalog\dto\Parameter;
use argilla\catalog\dto\ParameterName;
use argilla\catalog\dto\ParameterVariant;
use samdark\hydrator\Hydrator;
use Yii, DaoParameter;

Yii::import('frontend.share.components.dao.DaoParameter');

class ProductParameterRepository
{
  private $dao;

  private $parameterHydrator;

  private $parameterNameHydrator;

  private $parameterVariantHydrator;

  public function __construct()
  {
    $this->dao = new DaoParameter();
    $this->parameterNameHydrator = new Hydrator([
      'id' => 'id',
      'sync_id' => 'syncId',
      'name' => 'name',
      'type' => 'type',
      'parent' => 'groupId'
    ]);

    $this->parameterVariantHydrator = new Hydrator([
      'id' => 'id',
      'name' => 'name',
      'param_id' => 'parameterId'
    ]);

    $this->parameterHydrator = new Hydrator([
      'id' => 'id',
      'product_id' => 'productId',
      'param_id' => 'parameterId',
      'variant_id' => 'variantId',
      'value' => 'value'
    ]);
  }

  /**
   * @return ParameterName[]
   */
  public function getAllParameterNameWithVariants()
  {
    /**
     * @var ParameterName[] $dtoList
     */
    $criteria = new \CDbCriteria();
    $criteria->addCondition('parent = 2');
    $data = $this->dao->getParametersNameByCriteria($criteria);
    $dtoList = [];

    foreach($data as $datum)
    {
      $dtoList[$datum['id']] = $this->parameterNameHydrator->hydrate($datum, ParameterName::class);
    }

    $variants = $this->getVariants(['param_id' => array_keys($dtoList)]);
    foreach($variants as $variant)
    {
      $dtoList[$variant->parameterId]->variants[$variant->id] = $variant;
    }

    return $dtoList;
  }

  /**
   * @param array $attributes
   *
   * @return ParameterVariant[]
   */
  public function getVariants($attributes = [])
  {
    $data = $this->dao->getVariantsByAttributes($attributes);
    $dtoList = [];

    foreach($data as $datum)
    {
      $dtoList[$datum['id']] = $this->parameterVariantHydrator->hydrate($datum, ParameterVariant::class);
    }

    return $dtoList;
  }

  /**
   * @param $productIdList
   *
   * @return Parameter[]
   */
  public function getParameters($productIdList)
  {
    $data = $this->dao->getParametersByAttributes(['product_id' => $productIdList]);

    $parameters = [];
    foreach($data as $parameterData)
    {
      $parameters[$parameterData['id']] = $this->parameterHydrator->hydrate($parameterData, Parameter::class);
    }

    return $parameters;
  }

  /**
   * @param ParameterName $parameterName
   *
   * @throws \CDbException
   */
  public function insertParameterName(ParameterName $parameterName)
  {
    $data = $this->parameterNameHydrator->extract($parameterName);

    $parameterName->id = $this->dao->insertParameterName($data);
  }

  /**
   * @param ParameterVariant $variant
   *
   * @throws \CDbException
   */
  public function insertParameterVariant(ParameterVariant $variant)
  {
    if( empty($variant->parameterId) )
      $variant->parameterId = $variant->parameterName->id;

    $data = $this->parameterVariantHydrator->extract($variant);

    $variant->id = $this->dao->insertVariant($data);
  }

  /**
   * @param Parameter[] $parameters
   */
  public function insertPartParameters($parameters)
  {
    $insertor = $this->dao->createParameterInsertor();

    foreach($parameters as $parameter)
    {
      if( empty($parameter->parameterId) )
        $parameter->parameterId = $parameter->parameterName->id;

      if( empty($parameter->variantId) && !empty($parameter->variant) )
        $parameter->variantId = $parameter->variant->id;

      $data = $this->parameterHydrator->extract($parameter);
      $insertor->addAttributes($data);
    }

    $insertor->save(true);
  }

  /**
   * @param Parameter[] $parameters
   */
  public function deletePartParameters($parameters)
  {
    $idList = array_map(function (Parameter $parameter) {
      return $parameter->id;
    }, iterator_to_array($parameters));

    if( !empty($idList) )
      $this->dao->deleteParameters(['id' => $idList]);
  }
}