<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\ui;

use \Yii, \CHtml;

class CompareUI extends CollectionUI
{
  public $groupRelation;

  public $classChangeTab = 'change-tab-{keyCollection}';

  public function buttonChangeTab($text, $groupId, $htmlOptions = array())
  {
    $htmlOptions['class'] = empty($htmlOptions['class']) ? $this->classChangeTab : $htmlOptions['class'].' '.$this->classChangeTab;
    $htmlOptions['data-id'] = $groupId;

    return CHtml::tag('li', $htmlOptions, CHtml::tag('span', array(), $text));
  }

  public function buttonRemove($element, $text = '', $htmlOptions = array(), $confirm = true)
  {
    $htmlOptions['data-group-id'] = $this->getElementGroup($element)->id;

    return parent::buttonRemove($element, $text, $htmlOptions, $confirm);
  }

  public function buttonAdd($data, $text = '', $htmlOptions = array(), $buttonType = self::BT_TOGGLE)
  {
    return parent::buttonAdd($data, $text, $htmlOptions, $buttonType);
  }

  protected function getElementGroup($element)
  {
    return $element->{$this->groupRelation};
  }

  protected function registerScripts()
  {
    parent::registerScripts();
    $this->registerButtonChangeTabScript();
  }

  protected function registerButtonChangeTabScript()
  {
    $this->registerScript("$('body').on('click', '.{$this->classChangeTab}:not(.active)', function(e){
      e.preventDefault();
      $.fn.collection('{$this->keyCollection}').send({
        'action' : 'changeTab',
        'data' : $(this).data(),
        'afterAjaxScript' : function(element, data, action, response) {
          $(window).trigger('compareInit');
        }
      });
    });", \CClientScript::POS_LOAD);
  }
}