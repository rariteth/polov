<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\parameterExchange\repository;

use argilla\catalog\dto\ProductParameter;
use argilla\catalog\dto\ProductParameterName;
use argilla\catalog\dto\ProductParameterVariant;
use samdark\hydrator\Hydrator;
use Yii, DaoParameter;

Yii::import('frontend.share.components.dao.DaoParameter');

class ProductParameterRepository
{
  private $dao;

  private $paramNameHydrator;

  private $paramValueHydrator;

  public function __construct()
  {
    $this->dao = new DaoParameter();
    $this->paramNameHydrator = new Hydrator([
      'id' => 'id',
      'sync_id' => 'syncId',
      'name' => 'name'
    ]);

    $this->paramValueHydrator = new Hydrator([
      'id' => 'id',
      'name' => 'name',
      'param_id' => 'parameterId'
    ]);

  }

  /**
   * @return ProductParameterName[]
   */
  public function getAllParameterNameWithVariants()
  {
    /**
     * @var ProductParameterName[] $dtoList
     */
    $criteria = new \CDbCriteria();
    $criteria->addCondition('parent = 2');
    $data = $this->dao->getParametersNameByCriteria($criteria);
    $dtoList = [];

    foreach($data as $datum)
    {
      $dtoList[$datum['id']] = $this->paramNameHydrator->hydrate($datum, ProductParameterName::class);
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
   * @return ProductParameterVariant[]
   */
  public function getVariants($attributes = [])
  {
    $data = $this->dao->getVariantsByAttributes($attributes);
    $dtoList = [];

    foreach($data as $datum)
    {
      $dtoList[$datum['id']] = $this->paramValueHydrator->hydrate($datum, ProductParameterVariant::class);
    }

    return $dtoList;
  }

  /**
   * @param $productIdList
   *
   * @return ProductParameter[]
   */
  public function getParameters($productIdList)
  {
    $data = $this->dao->getParametersByAttributes(['product_id' => $productIdList]);

    $parameters = [];
    foreach($data as $parameterData)
    {
      $parameter = new ProductParameter();
      $parameter->id = $parameterData['id'];
      $parameter->value = $parameterData['value'];
      $parameter->productId = $parameterData['product_id'];
      $parameters[$parameter->id] = $parameter;
    }

    return $parameters;
  }
}