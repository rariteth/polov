<?php

namespace argilla\modules\productExportImport\entity;

class HeaderItem
{
  protected $table;

  protected $name;

  protected $label;

  public function __construct($name, $table, $label)
  {
    $this->name = $name;
    $this->table = $table;
    $this->label = $label;
  }

  public function __toString()
  {
    return !empty($this->label) ? $this->label : $this->name;
  }
}