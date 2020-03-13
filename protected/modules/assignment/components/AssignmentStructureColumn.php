<?php
namespace argilla\modules\assignment\components;

use BDataColumn, ProductModuleConfig;
use CException;

class AssignmentStructureColumn extends BDataColumn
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
    $this->value = function ($data ) {

      $labelList = [];
      foreach($this->structure as $element)
        if( isset($data->fieldStructure[$element]) )
          $labelList[] = $data->fieldStructure[$element];

      return implode(' / ', $labelList);
    };

    parent::init();
  }
}