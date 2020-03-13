<?php
namespace argilla\modules\assignment\components;

use CWidget;
use CHtml, Arr, ViewHelper;

class AssignmentFilterWidget extends CWidget
{
  public $namePrefix;

  public $structure;

  public $structureLabels;

  public $labelAttributes;

  public $valueList;

  public function run()
  {
    $structure = $this->structure;
    $template = '<div class="col-xs-2">{label}{input}</div>';
    $namePrefix = $this->namePrefix;
    $structureLabels = $this->structureLabels;
    $filter = [];

    foreach($structure as $field)
    {
      if( empty($structureLabels[$field]) )
        continue;

      asort($structureLabels[$field]);

      $items = ['' => '[Все]'] + $structureLabels[$field];
      $data = [
        'label' => CHtml::label(Arr::get($this->labelAttributes, $field, '&nbsp;'), "{$namePrefix}[$field]"),
        'input' => CHtml::dropDownList("{$namePrefix}[$field]", Arr::get($this->valueList, $field), $items, ['class' => 'form-control col-xs-2 input-sm'])
      ];

      $filter[] = $this->renderItem($data, $template);
    }

    echo implode(' ', $filter);
  }

  private function renderItem($data, $template)
  {
    return ViewHelper::replace($template, $data, true);
  }
}