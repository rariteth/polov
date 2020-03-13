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
use argilla\filter\components\ui\ItemUiInterface;
use CComponent, Arr, CHtml;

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

  public $uiClass = \argilla\filter\components\ui\ItemUi::class;

  protected $amount = 0;

  protected $label;

  protected $popularPosition;

  /**
   * @var $parent FilterElement
   */
  protected $parent;

  protected $hint;

  /**
   * @var ItemUiInterface
   */
  protected $ui;

  public function getFilter()
  {
    return $this->parent->parent;
  }

  public function getLabel()
  {
    if( $this->label == null )
    {
      $this->setLabel(Arr::get($this->parent->getItemLabels(), $this->id, self::UNDEFINED_NAME));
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

  /**
   * Возврашает класс рендера
   * @return ItemUiInterface
   */
  public function ui()
  {
    if( !$this->ui )
      $this->ui = new $this->uiClass($this);

    return $this->ui;
  }

  /**
   * Переменные шаблона $template {input} {label} {beginLabel} {labelTitle} {endLabel} {hint}
   * Переменные шаблона $hintTemplate {hint}
   * @see ItemUiInterface
   * @param string $template
   * @param array $labelOptions
   * @param array $inputOptions
   * @param string $hintTemplate
   */
  public function render($template = '{beginLabel}{labelTitle} {input}{endLabel}', $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    return $this->ui()->renderItem($template, $labelOptions, $inputOptions, $hintTemplate);
  }

  /**
   * Переменные шаблона $template {input} {label} {beginLabel} {labelTitle} {endLabel} {hint}
   * Переменные шаблона $hintTemplate {hint}
   * @see ItemUiInterface
   * @param $template
   * @param array $labelOptions
   * @param array $inputOptions
   * @param string $hintTemplate
   */
  public function renderSelectedItem($template = '{beginLabel}{labelTitle} {input}{endLabel}', $labelOptions = [], $inputOptions = [], $hintTemplate = '<span class="hint-icon" data-tooltip="{hint}"></span>')
  {
    return $this->ui()->renderSelectedItem($template, $labelOptions, $inputOptions, $hintTemplate);
  }

  /**
   * @param $content
   * @param array $htmlOptions
   */
  public function renderRemoveButton($content, $htmlOptions = [])
  {
    return $this->ui()->renderRemoveButton($content, $htmlOptions);
  }
}