<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */

namespace argilla\filter\components\elements\items;

use argilla\filter\components\Filter;
use argilla\filter\components\elements\FilterElement;

use CComponent, Arr, CHtml, ViewHelper, CMap;
/**
 * Class FilterElementItem
 * @property string $amount
 * @property string $label
 * @property string $name
 * @property string $cssId
 * @property string $image
 * @property Filter $filter
 */
class FilterElementItem extends CComponent
{
  const UNDEFINED_NAME = 'Не определено';

  /**
   * Элементы с позицией меньшей данного значения отображаются как популярные
   */
  const POPULAR_THRESHOLD = 100;

  public $id;

  protected $amount = 0;

  protected $label;

  protected $popularPosition;

  /**
   * @var $parent FilterElement
   */
  protected $parent;

  protected $hint;

  public function init()
  {
    parent::init();
  }

  public function getFilter()
  {
    return $this->parent->parent;
  }

  public function getLabel()
  {
    if( !isset($this->label) )
    {
      $this->setLabel(Arr::get($this->parent->itemLabels, $this->id, self::UNDEFINED_NAME));
    }

    return $this->label;
  }

  public function setLabel($label)
  {
    $this->label = $label;
  }

  public function setParent($parent)
  {
    $this->parent = $parent;
  }

  public function getHint()
  {
    return $this->hint;
  }

  public function setHint($hint)
  {
    $this->hint = $hint;
  }

  public function getParent()
  {
    return $this->parent;
  }

  public function getAmount()
  {
    return $this->amount;
  }

  public function setAmount($amount)
  {
    $this->amount = $amount;

    if( $this->amount == 0 )
    {
      $this->parent->disabled[$this->id] = $this->id;
    }
    else
    {
      unset($this->parent->disabled[$this->id]);
    }
  }

  public function getName()
  {
    if( !$this->parent->isMultiple() )
      return $this->parent->name;

    return !empty($this->parent->name) ? $this->parent->name.'['.$this->id.']' : '';
  }

  public function getCssId()
  {
    $cssId = !empty($this->parent->name) ? $this->parent->name.'['.$this->id.']' : '';

    return CHtml::getIdByName(str_replace('.', '_', $cssId));
  }

  public function isSelected()
  {
    if( $this->parent instanceof FilterElement )
    {
      return $this->parent->isItemSelected($this->id);
    }

    return false;
  }

  public function isNoIndex()
  {
    return $this->isSelected() || ($this->parent->id == 'amount_main' && $this->label == 'Да');
  }

  public function isDisabled()
  {
    return isset($this->parent->disabled[$this->id]);
  }

  public function getPopularPosition()
  {
    return $this->popularPosition;
  }

  public function setPopularPosition($position)
  {
    $this->popularPosition = $position;
  }

  public function isPopular()
  {
    return $this->popularPosition > 0 && $this->popularPosition < self::POPULAR_THRESHOLD;
  }

  public function ui()
  {

  }

  public function renderRemoveButton($content, $htmlOptions = array())
  {
    if( $this instanceof FilterElementItemSelected )
      return;

    if( $this->parent->getDefault() )
      return;

    $htmlOptions['id'] = 'remove_'.$this->cssId;
    $htmlOptions['class'] = isset($htmlOptions['class']) ? $htmlOptions['class'].' remove-btn' : 'remove-btn';
    $htmlOptions['data-remove'] = $this->cssId;
    $htmlOptions = Arr::mergeElement($htmlOptions, ['style' => 'cursor: pointer'], '; ');

    echo CHtml::link($content, null, $htmlOptions);
  }

  /**
   * Переменные шаблона {input} {label} {beginLabel} {labelTitle} {endLabel} {hint}
   *
   * @param string $template
   * @param array $inputOptions
   * @param array $labelOptions
   * @param string $hintTemplate
   */
  public function render($template = '{input}&nbsp;{label}', $inputOptions = [], $labelOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    $html = ViewHelper::replace($template, [
      'input' => $this->renderInput($inputOptions),
      'label' => CHtml::label($this->getLabel(), $this->cssId, $labelOptions),
      'beginLabel' => CHtml::tag('label', CMap::mergeArray($labelOptions, ['for' => $this->cssId]), false, false),
      'labelTitle' => $this->getLabel(),
      'endLabel' => CHtml::closeTag('label'),
      'hint' => $this->renderHint($hintTemplate),
      'amount' => $this->amount
    ], true);

    echo $html;
  }

  protected function renderInput($htmlOptions = array())
  {
    if( !$this->parent->isMultiple() )
    {
      $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => 'js-filter-radio-element']);
      $this->radioScript();
    }

    $htmlOptions = CMap::mergeArray($htmlOptions, array(
      'id' => $this->cssId,
      'value' => $this->id
    ));

    return CHtml::checkBox($this->name, $this->isSelected(), $htmlOptions);
  }

  protected function renderHint($hitTemplate = '')
  {
    if( !($hint = $this->getHint()) )
      return '';

    return ViewHelper::replace($hitTemplate, [
      'hint' => $hint
    ]);
  }

  protected function radioScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#dropdownScript', "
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
    ", CClientScript::POS_END);
  }
}