<?php
class ParameterStructureColumn extends BDataColumn
{
  public $structure = [];

  public $filterItemContainer = '';

  /**
   * @throws CException
   */
  public function init()
  {
    $header = implode(' / ', array_map(function($element) {
      return ProductModuleConfig::getInstance()->getLabel($element);
    }, $this->structure));

    $this->header = $header;
    $this->value = 'implode(" / ", $data->fieldStructure)';

    parent::init();
  }
}