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

  protected $id;

  protected $paramNameId;

  protected $variantId;

  protected $name;

  protected $type;

  protected $value;

  protected $variantSyncId;

  protected $paramNameSyncId;

  protected $paramGroupName = 'Общие';

  protected $paramGroupId;

  public function __construct($name, $type = self::CHECKBOX, $section = 0)
  {
    $this->name = $name;
    $this->type = $type;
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

  public function setParamGroupName($name)
  {
    $this->paramGroupName = $name;
  }

  public function getParamGroupName()
  {
    return $this->paramGroupName;
  }

  public function setParamGroupId($id)
  {
    $this->paramGroupId = $id;
  }

  public function getParamGroupId()
  {
    return $this->paramGroupId;
  }

  public function __toString()
  {
    return $this->name.'@type:'.$this->type;
  }

  public function toString()
  {
    return $this->__toString();
  }

  static function crateByString($string)
  {

  }
}
