<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package extensions.wysiwyg
 */
Yii::import('frontend.share.components.dao.DaoCommon');

class WysiwygWidget extends CInputWidget
{
  public $language = 'ru';

  public $options = array();

  public $skin = 'kama';

  public $defaultWysiwygType = 'ckEditor';

  private $basePath;

  private $assetsPath;

  static $types;

  public function init()
  {
    if( !isset($this->model) )
    {
      throw new CHttpException(500, '"model" have to be set!');
    }

    if( !isset($this->attribute) )
    {
      throw new CHttpException(500, '"attribute" have to be set!');
    }

    $this->basePath = dirname(__FILE__);
    $this->assetsPath = Yii::app()->getAssetManager()->publish($this->basePath.DIRECTORY_SEPARATOR.'assets');

    $this->registerScripts();
  }

  public function run()
  {
    $this->htmlOptions['id'] = $this->id;
    $this->htmlOptions['rows'] = 15;
    $this->htmlOptions['cols'] = 80;
    $this->htmlOptions['data-type'] = $this->getType();
    $this->htmlOptions['style'] = 'width: 99%';

     echo CHtml::tag('div', ['class' => 'wysiwyg-container'], CHtml::activeTextArea($this->model, $this->attribute, $this->htmlOptions));
  }

  private function getOptions()
  {
    return CMap::mergeArray($this->options, array(
      'language' => $this->language,
      'skin' => $this->skin
    ));
  }

  private function registerScripts()
  {
    Yii::app()->clientScript->registerScriptFile($this->assetsPath.'/ckEditor/ckeditor.js');
    Yii::app()->clientScript->registerScriptFile($this->assetsPath.'/markitup/jquery.markitup.js');
    Yii::app()->clientScript->registerScriptFile($this->assetsPath.'/markitup/sets/html/set.js');

    Yii::app()->clientScript->registerCssFile($this->assetsPath.'/markitup/skins/simple/style.css');
    Yii::app()->clientScript->registerCssFile($this->assetsPath.'/markitup/sets/html/style.css');
    Yii::app()->clientScript->registerScriptFile($this->assetsPath.'/wysiwyg-type.js');

    $jsonOptions = CJSON::encode($this->getOptions());

    $script = "
    argilla.backend.wysiwyg.url = '".Yii::app()->createUrl('settings/wysiwygType')."';
    argilla.backend.wysiwyg.init('{$this->id}', {$jsonOptions});
    ";

    Yii::app()->clientScript->registerScript('WysiwygWidgetScript#'.$this->id, $script, CClientScript::POS_LOAD);
  }

  protected function getTypes()
  {
    if( is_null(self::$types) )
    {
      $dao = new DaoCommon('{{wysiwyg_type}}');

      self::$types = CHtml::listData($dao->getAll(), 'id', 'type', 'url');
    }

    return self::$types;
  }

  protected function getType()
  {
    $url = preg_replace('/\?.*/', '', Yii::app()->request->requestUri);

    return Arr::get(Arr::get($this->getTypes(), $url, []), $this->id, $this->defaultWysiwygType);
  }
}