<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\collection\ui;

use \Yii, \CHtml;

class FavoriteUI extends CollectionUI
{
  protected $classMergeWithBasket = 'merge-{keyCollection}-with-basket';

  protected $classMergeWithCompare = 'merge-{keyCollection}-with-compare';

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

  protected function registerScripts()
  {
    parent::registerScripts();

    $this->registerScriptButtonMergeWithBasket();
    $this->registerScriptButtonMergeWithCompare();
  }
}