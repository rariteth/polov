<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\filter\components\ui;

use argilla\filter\components\Filter;
use CHtml, Yii, Arr, CClientScript, CJSON;
/**
 * Class FilterRender
 */
class FilterForm
{
  const HISTORY_SUBMIT_TYPE = 'history';

  const LIST_VIEW_SUBMIT_TYPE = 'listViewUpdate';

  const CUSTOM_SUBMIT_TYPE = 'custom';

  // Переход по url, без submit
  const URL_SUBMIT_TYPE = 'url';

  /**
   * @var Filter $parent
   */
  protected $parent;

  protected $clearFilterButtonId;

  protected $submitType = self::HISTORY_SUBMIT_TYPE;

  protected $listViewId = '';

  protected $formId;

  public function __construct($parent)
  {
    $this->parent = $parent;
    $this->clearFilterButtonId = 'js-clear-'.$this->parent->getFilterKey();
    $this->submitThroughHistory();
  }

  public function begin($ajaxSubmitUrl = null, $postSubmitUrl = null, $formId = null, $listViewId = 'product_list', $htmlOptions = [])
  {
    $this->listViewId = $listViewId;

    $this->formId = isset($formId) ? $formId : CHtml::getIdByName('filter'.$this->parent->getFilterKey());

    if( empty($ajaxSubmitUrl) )
      $ajaxSubmitUrl = Yii::app()->controller->getCurrentUrl();

    $htmlOption = array_merge($htmlOptions, [
      'id' => $this->formId,
      'name' => $this->parent->getFilterKey(),
      'autocomplete' => 'off',
      'data-submit-type' => $this->submitType
    ]);

    if( !empty($postSubmitUrl) )
      $htmlOption['data-post-submit-url'] = $postSubmitUrl;

    return CHtml::form($ajaxSubmitUrl, 'post', $htmlOption);
  }

  public function submitThroughHistory()
  {
    $this->setSubmitType(self::HISTORY_SUBMIT_TYPE);
  }

  public function submitThroughListView()
  {
    $this->setSubmitType(self::LIST_VIEW_SUBMIT_TYPE);
  }

  public function submitThroughCustomMethod()
  {
    $this->setSubmitType(self::CUSTOM_SUBMIT_TYPE);
  }

  public function submitThroughUrl()
  {
    $this->setSubmitType(self::URL_SUBMIT_TYPE);
  }

  function setSubmitType($submitType)
  {
    $this->submitType = $submitType;
  }

  public function submitProperty()
  {
    return CHtml::hiddenField($this->parent->getFilterKey().'[submit]', 1);
  }

  public function end()
  {
    $this->renderScripts();
    return CHtml::endForm();
  }

  public function renderSubmitButton($text, $htmlOptions = array())
  {
    $cssClass = 'js-submit-'.$this->parent->getFilterKey();
    $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => $cssClass]);
    return CHtml::link($text, '#', $htmlOptions);

    $script = "$('body').on('click', '.{$cssClass}', function(e) {
      e.preventDefault();
      $('#{$this->formId}').submit();
    });";
    Yii::app()->clientScript->registerScript('renderSubmitButton'.$this->parent->getFilterKey(), $script, CClientScript::POS_LOAD);
  }

  public function renderClearFilterButton($text, $htmlOptions = array(), $isAllowedShow = true, $template = '{link}')
  {
    if( $isAllowedShow && !$this->parent->showClearButton() )
      return '';

    if( Yii::app()->filter->isTypeUrl() )
    {
      $url = Yii::app()->request->getFilterUrl([]);
      $htmlOptions = Arr::mergeElement($htmlOptions, ['class' => ItemUrlUi::URL_CSS_CLASS]);
    }
    else
    {
      $htmlOptions['id'] = $this->clearFilterButtonId;
      $url = null;
    }

    $htmlOptions = Arr::mergeElement($htmlOptions, ['style' => 'cursor: pointer'], '; ');

    $out = \ViewHelper::replace($template, [
      'link' => CHtml::link($text, $url, $htmlOptions)
    ]);

    return $out;
  }

  protected function renderScripts()
  {
    $formOptions = array(
      'showMouseLoader' => true,
      'filterKey' => $this->parent->getFilterKey(),
      'submitType' => $this->submitType,
      'clearFilterButtonId' => $this->clearFilterButtonId,
      'listViewId' => $this->listViewId,
      'ajaxUpdateSelectors' => ['#product_list'],
      'filterUrlClass' => ItemUrlUi::URL_CSS_CLASS,
      'debug' => false
    );

    Yii::app()->clientScript->registerScript(
      'filterScripts'.$this->parent->getFilterKey(),
      "$('#{$this->formId}')['argillaFilter'](".CJSON::encode($formOptions).");",
      CClientScript::POS_LOAD
    );
  }
}