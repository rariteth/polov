<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\ui\render;

use argilla\filter\components\elements\FilterElement;
use Yii, CClientScript, CHtml;
use Arr;

class MobileElementRender
{
  /**
   * @var FilterElement
   */
  private $element;

  public function __construct(FilterElement $element)
  {
    $this->element = $element;
  }

  public function dropdown($htmlOptions = [], $labelForAll = 'Все')
  {
    $items = ['' => $labelForAll];

    $selected = null;
    foreach($this->element->getItems() as $item)
    {
      if( $item->isSelected() )
        $selected = $item->id;

      $items[$item->id] = $item->label;
    }

    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => 'js-not-submit-on-change js-mobile-filter-dropdown']);
    $htmlOptions['data-parent'] = $this->element->getName();

    $this->dropdownScript();

    return CHtml::dropDownList(null, $selected, $items, $htmlOptions);
  }

  private function dropdownScript()
  {
    Yii::app()->clientScript->registerScript(__CLASS__.'#dropdownScript', "
    document.addEventListener('DOMContentLoaded', function() {
      $('body').on('change', '.js-mobile-filter-dropdown', function(e) {
        if( $(this).val() == '' ) {
          var elements = argilla.dom.getElementByName($(this).data('parent'));
          elements.prop('checked', false);
          $(elements.get(0)).change();
        }
        else {
          var elements = argilla.dom.getElementByName($(this).data('parent'));
          elements.prop('checked', false);
          var element = argilla.dom.getElementByNameAndValue($(this).data('parent'), $(this).val());
          element.prop('checked', true).change();
        }
      });
    });
    ", CClientScript::POS_END);
  }
}