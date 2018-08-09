<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class ActivizmVariant
{
  const TYPE_COLOR_AND_SIZE = 'color_and_size';

  const TYPE_COLOR = 'color';

  const TYPE_SIZE = 'Resize';

  private static $units;

  private $id;

  private $color;

  private $size;

  private $type;

  private $category;

  private $system;

  /**
   * ActivizmVariant constructor.
   *
   * @param $id
   * @param $typeId
   * @param $color
   * @param $size
   */
  public function __construct($id, $typeId, $color = null, $size = null)
  {
    $this->id = $id;

    $units = $this->getUnits();
    if(!empty($color))
    {
      $this->color = $color['value'];
    }
    if(!empty($size) && isset($units[$typeId]))
    {
      $this->size = $size['value'];
      $this->category = $units[$typeId]['category'];
      $this->system = $units[$typeId]['unit'];
    }

    if(isset($this->color) && isset($this->size))
      $this->type = static::TYPE_COLOR_AND_SIZE;
    elseif(isset($this->color))
      $this->type = static::TYPE_COLOR;
    elseif(isset($this->size))
      $this->type = static::TYPE_SIZE;
  }

  public function getUnits()
  {
    if(static::$units === null)
    {
      $data = Yii::app()->db->createCommand()->from('{{product_unit}}')->queryAll();
      static::$units = Arr::index($data, 'type_id');
    }
    return static::$units;
  }

  /**
   * @return mixed
   */
  public function getId()
  {
    return $this->id;
  }

  /**
   * @return mixed
   */
  public function getColor()
  {
    return $this->color;
  }

  /**
   * @return mixed
   */
  public function getSize()
  {
    return $this->size;
  }

  /**
   * @return mixed
   */
  public function getType()
  {
    return $this->type;
  }

  /**
   * @return mixed
   */
  public function getSystem()
  {
    return $this->system;
  }

  /**
   * @return mixed
   */
  public function getCategory()
  {
    return $this->category;
  }
}