<?php

namespace argilla\modules\productExportImport\components\data;

class Options
{
  protected $options;

  public function __construct($options = [])
  {
    $this->options = $options;
  }

  public function isAllowAddNew()
  {
    return isset($this->options['allow_add_new']) ? $this->options['allow_add_new'] : true;
  }
}