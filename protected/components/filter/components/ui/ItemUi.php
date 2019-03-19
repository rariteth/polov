<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\ui;

use argilla\filter\components\elements\items\FilterElementItem;
use argilla\filter\components\elements\items\FilterElementItemSelected;
use Arr;
use CHtml;
use CMap;
use ViewHelper;

class ItemUi implements ItemUiInterface
{
  protected $item;

  public function __construct(FilterElementItem $item)
  {
    $this->item = $item;
  }

  public function renderItem($template = '{input}&nbsp;{label}', $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $label = $this->item->getLabel();
    $cssId = $this->item->getCssId();

    $html = ViewHelper::replace($template, [
      'input' => $this->renderInput($inputOptions),
      'label' => CHtml::label($label, $cssId, $labelOptions),
      'beginLabel' => CHtml::tag('label', CMap::mergeArray($labelOptions, ['for' => $cssId]), false, false),
      'labelTitle' => $label,
      'endLabel' => CHtml::closeTag('label'),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->item->getAmount()
    ], true);

    return $html;
  }

  public function renderSelectedItem($template = '{input}&nbsp;{label}', $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    return $this->renderItem($template, $labelOptions, $inputOptions, $hintTemplate);
  }

  public function renderRemoveButton($content, $htmlOptions = array())
  {
    if( $this instanceof FilterElementItemSelected )
      return '';

    if( $this->item->getParent()->getDefault() )
      return '';

    $htmlOptions['id'] = 'remove_'.$this->item->cssId;
    $htmlOptions['class'] = isset($htmlOptions['class']) ? $htmlOptions['class'].' js-remove-btn' : 'js-remove-btn';
    $htmlOptions['data-remove'] = $this->item->cssId;
    $htmlOptions = Arr::mergeElement($htmlOptions, ['style' => 'cursor: pointer'], '; ');

    return CHtml::link($content, null, $htmlOptions);
  }

  protected function renderInput($htmlOptions = array())
  {
    /*    $htmlOptions = CMap::mergeArray($htmlOptions, array(
          'id' => $this->cssId,
          'value' => $this->id,
          'class' => 'hidden'
        ));

        return CHtml::radioButton($this->name, $this->isSelected(), $htmlOptions);    */

    if( !$this->item->getParent()->isMultiple() )
    {
      $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => 'js-filter-radio-element']);
      $this->radioScript();
    }

    $htmlOptions = CMap::mergeArray($htmlOptions, array(
      'id' => $this->item->cssId,
      'value' => $this->item->id
    ));

    return CHtml::checkBox($this->item->name, $this->item->isSelected(), $htmlOptions);
  }

  protected function renderHint($hitTemplate = '')
  {
    if( !($hint = $this->item->getHint()) )
      return '';

    return ViewHelper::replace($hitTemplate, [
      'hint' => $hint
    ]);
  }

  protected function radioScript()
  {
    \Yii::app()->clientScript->registerScript(__CLASS__.'#dropdownScript', "
    document.addEventListener('DOMContentLoaded', function() {
      $('body').on('click', '.js-filter-radio-element', function(e) {
      var element = argilla.dom.getElementByNameAndValue($(this).attr('name'), $(this).val()).prop('checked');
      if( !element )
        return true;

        var elements = argilla.dom.getElementByName($(this).attr('name'));
        elements.prop('checked', false);
        $(this).prop('checked', true);
      });
    });
    ", \CClientScript::POS_END);
  }
}