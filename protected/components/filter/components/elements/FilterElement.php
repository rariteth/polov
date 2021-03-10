<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>, Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\elements;

use argilla\filter\components\elements\url\FilterElementUrlColor;
use argilla\filter\components\FilterState;
use argilla\filter\components\Filter;
use argilla\filter\components\elements\items\FilterElementItem;
use argilla\filter\components\ui\FilterElementUi;
use CComponent, Yii, Arr;
use SortingHelper;

Yii::import('share.helpers.SortingHelper');

/**
 * Class FilterElement
 * @package argilla\filter\components\elements
 * @property string $name
 * @property array $htmlOptions
 * @property Filter $parent
 */
abstract class FilterElement extends CComponent
{
  const MERGE_TYPE_SINGLE = 'NULL';

  const MERGE_TYPE_MULTIPLY_OR = 'OR';

  const MERGE_TYPE_MULTIPLY_AND = 'AND';

  const SORT_BY_ALPHABET = 0;

  const SORT_BY_POSITION = 1;

  public $id;

  public $key;

  public $label;

  public $notice;

  public $position;

  public $selected;

  public $disabled = [];

  public $itemClass = 'argilla\\filter\\components\\elements\\items\\FilterElementItem';

  /**
   * @var FilterElementItem[] $items
   */
  public $items = [];

  /**
   * Показывать если всего одно значение
   * @var bool $showOne
   */
  public $showOne = false;

  public $collapsed = true;

  /** @var bool Скрывать занчения по умолчанию */
  protected $hideDefaultValue = false;

  protected $htmlOptions = [];

  /**
   * @var Filter
   */
  protected $parent;

  /**
   * @var bool В фильтре показываем только популярные значения, остальные скрываем под кат
   */
  protected $showPopular = false;

  protected $default;

  /**
   * @var array
   */
  protected $itemLabels = [];

  protected $itemPositionList = [];

  /**
   * @var boolean
   */
  protected $hidden;

  protected $sortingType = self::SORT_BY_ALPHABET;

  protected $multiSelect = true;

  protected $groups = [];

  protected $ui;

  protected $parentFilterElementId;


  /** Обработка при сохранение кэша */
  public function __sleep()
  {
    $propertyNameList = get_object_vars($this);

    /** Удаляем сслыку на устаревший объект, что бы не вводил в заблуждение */
    unset($propertyNameList['parent']);

    return array_keys($propertyNameList);
  }


  public function setDefaultState()
  {
    $parent = $this->getParent();
    $state = $parent->getState();

    if( !$state->isSelected($this->id) && !is_null($this->getDefault()) )
      $state->addElementState($this->id, [$this->getDefault() => $this->getDefault()]);
  }

  public function resetDefaultState()
  {
    $parent = $this->getParent();
    $state = $parent->getState();

    if( $state->isSelected($this->id) && !is_null($this->getDefault()) )
      $state->remove($this->id);
  }

  public function setParent($parent)
  {
    $this->parent = $parent;
  }

  public function getParent()
  {
    return $this->parent;
  }

  public function getName()
  {
    return $this->parent->getFilterKey().'['.$this->id.']';
  }

  /**
   * @return array
   */
  public function getDisabled()
  {
    $disabled = array();
    foreach($this->disabled as $key)
      $disabled[$key] = array('disabled' => 'disabled');

    return $disabled;
  }

  /**
   * @param $itemId
   *
   * @return bool
   */
  public function isItemSelected($itemId)
  {
    return $this->parent->getState()->isSelected($this->id, $itemId);
  }

  public function isSelected()
  {
    return $this->parent->getState()->isSelected($this->id);
  }

  /**
   * @return FilterElementItem[]
   */
  public function getItems()
  {
    return array_filter($this->items, function (FilterElementItem $item)
    {
      if( $item->getLabel() == 'Не определено' )
        return 0;

      return !$item->isDisabled();
    });
  }

  /**
   * @return FilterElementItem[]
   */
  public function getSelectedItems()
  {
    return array_filter($this->items, function (FilterElementItem $item)
    {
      return $item->isSelected();
    });
  }

  /**
   * @param array $items
   * @param FilterState $state
   */
  public function buildItems($items, $state)
  {
    $this->clear();

    foreach($items as $itemId => $amount)
    {
      try
      {
        $this->items[$itemId] = $this->createItem($itemId, $amount);
      }
      catch(\Exception $e)
      {
        Yii::log($e->getMessage(), \CLogger::LEVEL_WARNING);
      }
    }

    $this->setSelected($state);

    $this->items = $this->sortItems($this->items);
  }

  /**
   * @param $value
   *
   * @return $value
   */
  public function prepareAvailableValue($value)
  {
    return $value;
  }

  public function isMultiple()
  {
    return $this->multiSelect;
  }

  public function setMultiSelect(bool $value)
  {
    $this->multiSelect = $value;
  }

  public function clear()
  {
    $this->selected = null;
    $this->disabled = array();
    $this->items = array();
  }

  public function disableAll()
  {
    $this->disabled = array_flip(array_keys($this->items));
  }

  public function setShowPopular($showPopular)
  {
    $this->showPopular = $showPopular;
  }

  /**
   * Показываем кнопку еще и сортируем элементы по позиции только если у какого-то елемента
   * эта позиция проставлена. Если ни у одного элемента нет популярной позиции - то отобажаем
   * их по алфивиту без конпки "Еще"
   * @return bool
   */
  public function isShowPopular()
  {
    $maxPosition = 0;

    foreach($this->getItems() as $item)
      $maxPosition = $item->getPopularPosition() > 0 ? $item->getPopularPosition() : $maxPosition;

    return $this->showPopular && $maxPosition > 0 && count($this->getItems()) > 2;
  }

  public function setDefault($default)
  {
    $this->default = $default;
  }

  public function getDefault()
  {
    return $this->default;
  }

  public function addItem(FilterElementItem $item)
  {
    $item->setParent($this);
    $this->items[$item->id] = $item;
  }

  public function setItemLabels($itemLabels = [])
  {
    $this->itemLabels = $itemLabels;
  }

  public function getItemLabels()
  {
    return $this->itemLabels;
  }

  public function setItemPositionList($itemPositionList)
  {
    foreach($itemPositionList as $id => $position)
    {
      if( !empty($position) )
        $this->itemPositionList[$id] = $position;
    }
  }

  public function setHidden($hidden)
  {
    $this->hidden = $hidden;
  }

  public function isHidden()
  {
    return $this->hidden;
  }

  /**
   * @param $sortingType - способ сортировки FilterElement::SORT_BY_ALPHABET или FilterElement::SORT_BY_POSITION
   */
  public function setSortingType($sortingType)
  {
    $sortingType = intval($sortingType);

    if( !in_array($sortingType, [self::SORT_BY_ALPHABET, self::SORT_BY_POSITION]) )
      throw new RuntimeException('Ошибка. Не известый тип сортировки');

    $this->sortingType = $sortingType;
  }

  public function isColor()
  {
    return $this instanceof FilterElementColor || $this instanceof FilterElementUrlColor;
  }

  public function isSlider()
  {
    return $this instanceof FilterElementSlider;
  }

  /**
   * @return FilterElementUi
   */
  public function ui()
  {
    if( is_null($this->ui) )
    {
      $this->ui = new FilterElementUi($this);
    }

    return $this->ui;
  }

  public function addToGroup($group)
  {
    $this->groups[$group] = $group;
  }

  /**
   * @return bool
   */
  public function isCollapsed()
  {
    return $this->collapsed;
  }

  /**
   * @param bool $collapsed
   */
  public function setCollapsed($collapsed)
  {
    $this->collapsed = $collapsed;
  }

  /**
   * @return array
   */
  public function getGroups()
  {
    return $this->groups;
  }

  /**
   * @param FilterState $state
   */
  protected function setSelected(FilterState $state)
  {
    $this->selected = $state->isSelected($this->id) ? $state->offsetGet($this->id) : [];
  }

  /**
   * @return bool
   */
  public function isHideDefaultValue(): bool
  {
    return $this->hideDefaultValue;
  }

  /**
   * @param bool $hideDefaultValue
   *
   * @return FilterElement
   */
  public function setHideDefaultValue(bool $hideDefaultValue): FilterElement
  {
    $this->hideDefaultValue = $hideDefaultValue;

    return $this;
  }

  /**
   * @return mixed
   */
  public function getParentFilterElementId()
  {
    return $this->parentFilterElementId;
  }

  /**
   * @param mixed $parentFilterElementId
   *
   * @return FilterElement
   */
  public function setParentFilterElementId($parentFilterElementId)
  {
    $this->parentFilterElementId = $parentFilterElementId;

    return $this;
  }


  /**
   * @param $itemId
   * @param int $amount
   *
   * @return FilterElementItem
   */
  protected function createItem($itemId, $amount = 0)
  {
    /**
     * @var $item FilterElementItem
     */
    $item = new $this->itemClass;
    $item->id = $itemId;
    $item->setParent($this);
    $item->setAmount($amount);
    $item->setPopularPosition(Arr::get($this->itemPositionList, $itemId));

    return $item;
  }

  protected function sortItems($items)
  {
    if( empty($items) )
      return $items;

    if( $this->sortingType === self::SORT_BY_ALPHABET )
    {
      if( !empty($this->itemLabels) )
      {
        $sortedItems = array();
        foreach($this->itemLabels as $key => $label)
          if( isset($items[$key]) )
            $sortedItems[$key] = $items[$key];

        $items = $sortedItems;
      }
      else
      {
        uasort($items, function ($a, $b)
        {
          return strnatcmp($a->label, $b->label);
        });
      }
    }
    else if( $this->sortingType === self::SORT_BY_POSITION )
    {
      if( !empty($this->itemPositionList) )
      {
        uasort($items, function ($a, $b) {
          $aPos = Arr::get($this->itemPositionList, $a->id, 0);
          $bPos = Arr::get($this->itemPositionList, $b->id, 0);

          $posCompare = SortingHelper::cmp($aPos, $bPos);

          if( $posCompare != 0 )
            return $posCompare;

          $nameCompare = SortingHelper::cmp($a->getLabel(), $b->getLabel());
          return $nameCompare;
        });
      }
    }

    return $items;
  }

  protected function getHtmlOptions()
  {
    $options = $this->htmlOptions;
    if( !empty($this->itemUrls) )
    {
      $options['class'] = trim(Arr::get($options, 'class', '').' url-dependence');
      $options['data-key'] = $this->id;
    }

    return $options;
  }

  protected function setHtmlOptions($options)
  {
    $this->htmlOptions = $options;
  }
}
