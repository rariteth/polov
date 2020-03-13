<?php
namespace argilla\modules\contentSync;

class SchemaElement
{
  protected $tableFrom;

  protected $tableTo;

  protected $fields;

  protected $checkForeignKey;

  public function __construct($tableFrom, $tableTo, $fields, $checkForeignKey)
  {
    $this->tableFrom = $tableFrom;
    $this->tableTo = $tableTo;
    $this->fields = $fields;
    $this->checkForeignKey = $checkForeignKey;
  }

  /**
   * @return mixed
   */
  public function getTableFrom()
  {
    return $this->tableFrom;
  }

  /**
   * @return mixed
   */
  public function getTableTo()
  {
    return $this->tableTo;
  }

  /**
   * @return mixed
   */
  public function getFields()
  {
    return $this->fields;
  }

  public function isCheckForeignKey()
  {
    return $this->checkForeignKey;
  }
}