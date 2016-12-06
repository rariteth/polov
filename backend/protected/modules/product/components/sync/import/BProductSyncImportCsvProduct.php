<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class BProductSyncImportCsvProduct
{
  private $id;

  private $attributes;

  public function __construct($id, array $attributes)
  {
    $this->id = $id;
    $this->attributes = $attributes;
  }

  public function getId()
  {
    return $this->id;
  }

  public function getAttributes()
  {
    return $this->attributes;
  }
}