<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\ui;

use argilla\collection\base\FCollectionElement;
use \Yii, \CHtml;

class FavoriteUI extends CollectionUI
{
  protected $classMergeWithBasket = 'merge-{keyCollection}-with-basket';

  protected $classMergeWithCompare = 'merge-{keyCollection}-with-compare';

  protected $classRemoveAll = 'remove-all-{keyCollection}';

  protected $classCommentElement = 'comment-element-{keyCollection}';

  protected $classCheckElement = 'check-element-{keyCollection}';

  public function buttonMergeWithBasket($text = '', $htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classMergeWithBasket);

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonMergeWithCompare($text = '', $htmlOptions = array())
  {
    $this->appendHtmlOption($htmlOptions, $this->classMergeWithCompare);

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function buttonRemoveAll($text = '', $htmlOptions = array(), $confirm = true)
  {
    $this->appendHtmlOption($htmlOptions, $this->classRemoveAll);

    if( $confirm !== false)
      $htmlOptions['data-confirm'] = ($confirm === true ? 'true' : CJavaScript::quote($confirm));

    return CHtml::link($text, '#', $htmlOptions);
  }

  public function inputCommentElement($element, $htmlOptions = array())
  {
    /**
     * @var FCollectionElement $element
     */
    $this->appendHtmlOption($htmlOptions, $this->classCommentElement);

    if( empty($htmlOptions['data-index']) )
      $htmlOptions['data-index'] = $element->collectionIndex;

    $param = $element->getCollectionItems('comment');
    $paramValue = ($param instanceof \FCollectionCustomParameter ? $param->getOrderItemValue() : null);

    $value = (isset($htmlOptions['value']) ? $htmlOptions['value'] : (string) $paramValue);

    return CHtml::textArea('comment', $value, $htmlOptions);
  }

  public function inputCheckElement($element, $htmlOptions = array())
  {
    /**
     * @var FCollectionElement $element
     */
    $this->appendHtmlOption($htmlOptions, $this->classCheckElement);

    if( empty($htmlOptions['data-index']) )
      $htmlOptions['data-index'] = $element->collectionIndex;

    $param = $element->getCollectionItems('check');
    $paramValue = ($param instanceof \FCollectionCustomParameter ? $param->getOrderItemValue() : null);

    $value = (bool) (isset($htmlOptions['checked']) ? $htmlOptions['checked'] : $paramValue);

    return CHtml::checkBox('check', $value, $htmlOptions);
  }

  public function buttonRemove($data, $text = '', $htmlOptions = array(), $confirm = true)
  {
    $preparedData = $this->prepareInputData($data);

    $this->appendHtmlOption($htmlOptions, $this->classRemove);

    if( $confirm !== false)
      $htmlOptions['data-confirm'] = ($confirm === true ? 'true' : \CJavaScript::quote($confirm));

    $htmlOptions['name'] = 'remove';

    return CHtml::tag('button', \CMap::mergeArray($preparedData, $htmlOptions), '');
    //return CHtml::button($text, \CMap::mergeArray($preparedData, $htmlOptions));
  }

  protected function registerScriptButtonMergeWithBasket()
  {
    $url = Yii::app()->controller->createUrl('favorite/mergeWithBasket');

    $this->registerScript("$('body, .{$this->classMergeWithBasket}').on('click', '.{$this->classMergeWithBasket}', function(e){
      e.preventDefault();

      var collection = $.fn.collection('{$this->keyCollection}');

      collection.send({
        'url' : '{$url}',
        'action' : 'mergeWithBasket',
      });
    });");
  }

  protected function registerScriptButtonMergeWithCompare()
  {
    $url = Yii::app()->controller->createUrl('favorite/mergeWithCompare');

    $this->registerScript("$('body, .{$this->classMergeWithCompare}').on('click', '.{$this->classMergeWithCompare}', function(e){
      e.preventDefault();

      var collection = $.fn.collection('{$this->keyCollection}');

      collection.send({
        'url' : '{$url}',
        'action' : 'mergeWithCompare',
      });
    });");
  }

  protected function registerScriptButtonRemoveAll()
  {
    $this->registerScript("$('body, .{$this->classRemoveAll}').on('click', '.{$this->classRemoveAll}', function(e){
      e.preventDefault();

      if( $(this).data('remove-toggle') == 0 )
        return;

      var self = this;

      var makeAction = function()
      {
        var collection = $.fn.collection('{$this->keyCollection}');

        collection.send({
          'element' : $(self),
          'action' : 'removeAll',
          'data' : $(self).data()
        });
      }

      var confirmValue = $(this).data('confirm');

      if( confirmValue !== undefined )
      {
        alertify.confirm(confirmValue === true ? 'Вы уверены?' : confirmValue, function(answer) {
          if( answer )
          {
            makeAction();
          }
        });
      }
      else
      {
        makeAction();
      }
    });");
  }

  protected function registerScriptInputCommentElement()
  {
    $this->registerScript("$('body, .{$this->classCommentElement}').on('change', '.{$this->classCommentElement}', function(e){
      e.preventDefault();

      var self = this;

      var makeAction = function()
      {
        var collection = $.fn.collection('{$this->keyCollection}');

        collection.send({
          'element' : $(self),
          'action' : 'addComment',
          'data' : $.extend({}, $(self).data(), {'value': $(self).val()})
        });
      }

      makeAction();
    });");
  }

  protected function registerScriptInputCheckElement()
  {
    $this->registerScript("$('body, .{$this->classCheckElement}').on('change', '.{$this->classCheckElement}', function(e){
      e.preventDefault();

      var self = this;

      var makeAction = function()
      {
        var collection = $.fn.collection('{$this->keyCollection}');

        collection.send({
          'element' : $(self),
          'action' : 'toggleCheck',
          'data' : $.extend({}, $(self).data(), {'value': Number($(self).prop('checked'))})
        });
      }

      makeAction();
    });");
  }

  protected function registerScripts()
  {
    parent::registerScripts();

    $this->registerScriptButtonMergeWithBasket();
    $this->registerScriptButtonMergeWithCompare();
    $this->registerScriptButtonRemoveAll();
    $this->registerScriptInputCommentElement();
    $this->registerScriptInputCheckElement();
  }
}