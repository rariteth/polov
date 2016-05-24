<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
/**
 * Class ParameterWriter
 * @mixin DaoParametersBehavior
 */
class ParameterWriter extends CComponent
{
  /**
   * @var int $defaultCommonParameterGroup - id группы общих параметров
   */
  public $defaultCommonParameterGroup = 2;

  protected $parameterNamesCache = array();

  protected $parameterGroupCache = array();

  private $parameterVariantsCache = array();

  /**
   * @var FileLogManager
   */
  protected $logger;

  public function __construct(FileLogManager $logger)
  {
    $this->logger = $logger;
    $this->attachBehavior('daoParametersBehavior', array('class' => 'frontend.share.behaviors.DaoParametersBehavior'));
  }

  public function saveParameters(BProduct $product, $data, $sectionModel = null)
  {
    foreach($data as $attributes)
    {
      if( empty($attributes['name']) || empty($attributes['value']) )
        continue;

      try
      {
        $parameterGroupId = $this->getParameterGroupId($sectionModel, Arr::cut($attributes, 'common'));
        $parameterName = $this->getParameterName(Arr::cut($attributes, 'name'), Arr::cut($attributes, 'type'), $parameterGroupId, Arr::cut($attributes, 'key'));
      }
      catch(WarningException $e)
      {
        throw new WarningException($e->getMessage().' product_id = '.$product->id);
      }

      foreach($this->prepareVariantValues(Arr::cut($attributes, 'value')) as $variant)
      {
        try
        {
          $this->saveProductParameter($variant, $attributes, $parameterName, $product);
        }
        catch(WarningException $e)
        {
          $this->logger->warning($e->getMessage().' product_id = '.$product->id);
        }
      }
    }
  }


  private function saveParameterAssignment(BProductParamName $parameterName, array $attributes)
  {
    if( empty($attributes['section_id']) )
      return;

    $parameterAssignment = new BProductParamAssignment();
    $parameterAssignment->setAttributes($attributes);
    $parameterAssignment->param_id = $parameterName->id;

    if( !$parameterAssignment->save() )
    {
      throw new WarningException('Ошибка при создании ParameterAssignment для парамера '.$parameterName->name);
    }
  }


  /**
   * @param $name
   * @param string $type
   * @param integer $parameterGroupId
   * @param string $key
   *
   * @return mixed
   * @throws WarningException
   */
  protected function getParameterName($name, $type = 'checkbox', $parameterGroupId, $key = '')
  {
    $cashKey = mb_strtolower($name).$parameterGroupId;
    $parameterName = Arr::get($this->parameterNamesCache, $cashKey);
    if( !$parameterName )
    {
      $criteria = new CDbCriteria();
      $criteria->compare('name', $name);
      $criteria->compare('parent', '>'.BProductParamName::ROOT_ID);
      $criteria->compare('parent', $parameterGroupId);
      $parameterName = BProductParamName::model()->find($criteria);
    }

    if( !$parameterName )
    {
      $parameterName = new BProductParamName();
      $parameterName->parent = $parameterGroupId;
      $parameterName->name = $name;
      $parameterName->type = $type;
      $parameterName->key = $key;

      if( !$parameterName->save() )
      {
        throw new WarningException('Ошибка при создании параметра '.$name);
      }
    }

    $this->parameterNamesCache[$cashKey] = $parameterName;

    return $this->parameterNamesCache[$cashKey];
  }


  /**
   * @param BProductSection|null $sectionModel
   * @param bool $common
   *
   * @return BProductParamName
   * @throws WarningException
   */
  protected function getParameterGroupId($sectionModel = null, $common = false)
  {
    if( $common )
      return $this->defaultCommonParameterGroup;

    if( !($sectionModel instanceof BProductSection) )
      return $this->defaultCommonParameterGroup;

    if( !isset($this->parameterGroupCache[$sectionModel->id]) )
    {
      $parameterName = BProductParamName::model()->findByAttributes(array('parent' => BProductParamName::ROOT_ID, 'name' => $sectionModel->name));

      if( !$parameterName )
      {
        $parameterName = new BProductParamName();
        $parameterName->parent = BProductParamName::ROOT_ID;
        $parameterName->name = $sectionModel->name;

        if( !$parameterName->save() )
        {
          throw new WarningException('Ошибка при создании группы параметров '.$parameterName->name);
        }
        $this->saveParameterAssignment($parameterName, array('section_id' => $sectionModel->id));
      }

      $this->parameterGroupCache[$sectionModel->id] = $parameterName;
    }

    return $this->parameterGroupCache[$sectionModel->id]->id;
  }

  private function prepareVariantValues($data)
  {
    if( $data == '' || (is_array($data) && empty($data)) )
      return array();

    if( !is_array($data) )
    {
      $values = array($data);
    }
    else
    {
      $values = $data;
    }

    return Arr::trim($values);
  }

  private function saveProductParameter($variantName, $attributes, BProductParamName $parameterName, BProduct $product)
  {
    $parameter = new BProductParam();
    $parameter->setAttributes($attributes, false);
    $parameter->param_id = $parameterName->id;
    $parameter->product_id = $product->id;

    if( $parameterName->type === 'checkbox' )
    {
      $parameter->variant_id = $this->getVariantId($parameterName->id, $variantName);
    }
    else
    {
      $parameter->value = $variantName;
    }

    try
    {
      if( !$parameter->save() )
      {
        throw new ImportModelValidateException($parameter, 'Ошибка при создании параметра продукта');
      }
    }
    catch(CDbException $e)
    {
      throw new WarningException('Ошибка при создании параметра parameter_id = '.$parameterName->id.' '.$e->getMessage(), $e->getCode());
    }
  }

  private function getVariantId($paramId, $name)
  {
    $variant = $this->getVariantByCondition('param_id = :param_id AND name = :name', array(':param_id' => $paramId, ':name' => $name));

    if( $variant )
      return $variant['id'];

    try
    {
      return $this->insertVariant($paramId, $name);
    }
    catch(CDbException $e)
    {
      if( strpos($e->getMessage(), 'CDbCommand failed to execute the SQL statement: SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry') !== false )
      {
        throw new WarningException('Дублирование варианта "'.$name.'"');
      }
      else
      {
        throw $e;
      }
    }
  }

/*  private function getVariantId($paramId, $name)
  {
    if( !$variant = Arr::get($this->parameterVariantsCache, $paramId.$name, BProductParamVariant::model()->findByAttributes(array('param_id' => $paramId, 'name' => $name))) )
    {
      $variant = new BProductParamVariant();
      $variant->param_id = $paramId;
      $variant->name = $name;

      try
      {
        if( !$variant->save() )
          throw new ImportModelValidateException($variant, 'Ошибка при создании варианта для параметра '.$name.' id = '.$paramId);
      }
      catch(CDbException $e)
      {
        if( strpos($e->getMessage(), 'CDbCommand failed to execute the SQL statement: SQLSTATE[23000]: Integrity constraint violation: 1062 Duplicate entry') !== false )
        {
          throw new WarningException('Дублирование варианта "'.$name.'"');
        }
        else
        {
          throw $e;
        }
      }

      $this->parameterVariantsCache[$paramId.$name] = $variant;
    }

    return $variant->id;
  }*/
}