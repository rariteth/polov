<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
class ParamContainer
{
  const CHECKBOX = 'checkbox';

  const TEXT = 'text';

  const RADIO = 'radio';

  const OPTION_DELIMITER = '@';

  protected $id;

  protected $paramNameId;

  protected $variantId;

  protected $name;

  protected $type;

  protected $value;

  protected $variantSyncId;

  protected $paramNameSyncId;

  /**
   * @var ParamGroup $paramGroup
   */
  protected $paramGroup;

  /**
   * @var $valueDelimiter null - разделитель значений параметров задается в ini
   */
  protected $valueDelimiter = null;

  public function __construct($name, $type = self::CHECKBOX, $section = 0)
  {
    $this->name = $name;
    $this->type = $type;
    $this->paramGroup = new ParamGroup();
  }

  public function getId()
  {
    return $this->id;
  }

  public function setId($id)
  {
    $this->id = $id;
  }

  public function getParamNameId()
  {
    return $this->paramNameId;
  }

  public function setParamNameId($id)
  {
    $this->paramNameId = $id;
  }

  public function getVariantId()
  {
    return $this->variantId;
  }

  public function setVariantId($id)
  {
    $this->variantId = $id;
  }

  public function getName()
  {
    return $this->name;
  }

  public function getType()
  {
    return $this->type;
  }

  public function getValue()
  {
    return $this->value;
  }

  public function setValue($value)
  {
    $this->value = $value;
  }

  public function getVariantSyncId()
  {
    return $this->variantSyncId;
  }

  public function setVariantSyncId($syncId)
  {
    $this->variantSyncId = $syncId;
  }

  public function getParamNameSyncId()
  {
    return $this->paramNameSyncId;
  }

  public function setParamNameSyncId($syncId)
  {
    $this->paramNameSyncId = $syncId;
  }

  public function setParamGroup($paramGroup)
  {
    $this->paramGroup = $paramGroup;
  }

  /**
   * @return ParamGroup
   */
  public function getParamGroup()
  {
    return $this->paramGroup;
  }

  public function setValueDelimiter($valueDelimiter)
  {
    $this->valueDelimiter = $valueDelimiter;
  }

  public function getValueDelimiter()
  {
    return $this->valueDelimiter;
  }

  /**
   * @param $string
   * @param null $defaultName
   *
   * @return ParamContainer
   */
  static function createByString($string, $defaultName = null)
  {
    $properties = explode(self::OPTION_DELIMITER, $string);
    if( $defaultName && empty($properties[0]) )
    {
      Arr::cut($properties, 0);
      $name = $defaultName;
    }
    else
    {
      $name = Arr::cut($properties, 0);
    }

    $type = null;
    $otherProperties = array();
    $paramGroup = null;

    foreach($properties as $property)
    {
      list($optionName, $optionValue) = explode(':', $property);

      switch($optionName)
      {
        case 'type':
          if( !in_array($optionValue, array(self::CHECKBOX, self::TEXT, self::RADIO)) )
            throw new RuntimeException('Не известный тип '.$optionValue);
          $type = $optionValue;
          break;

        case 'paramNameId':
        case 'paramNameSyncId':
        case 'valueDelimiter':
          $otherProperties[$optionName] = $optionValue;
          break;

        case 'groupAssignment':
          $paramGroup = new ParamGroup();
          $paramGroup->groupByAssignment($optionValue);
          break;

        case 'groupName':
          $paramGroup = new ParamGroup();
          $paramGroup->groupByName($optionValue);
          break;

        default:
          throw new RuntimeException('Не известное свойство '.$optionName);
          break;
      }
    }

    $paramContainer = new ParamContainer($name, $type);
    foreach($otherProperties as $name => $value)
    {
      $methodName = 'set'.Utils::ucfirst($name);
      $paramContainer->{$methodName}($value);
    }

    if( !empty($paramGroup) )
      $paramContainer->setParamGroup($paramGroup);

    return $paramContainer;
  }
}
