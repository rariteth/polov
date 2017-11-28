<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 *
 * @link http://ru.cackle.me/help/widget-api - документация
 * @property null|string|CActiveRecord $channel
 */
abstract class CackleWidget extends CWidget
{
  public $siteId;

  public $container;

  public $channel;

  public $ssoAuth;

  private $widgetOptions;

  private static $innerCounter = 1;

  public function init()
  {
    $this->registerCommonScript();
    $this->widgetOptions = $this->getWidgetOptions();
  }

  public function run()
  {
    if( $container = $this->getContainer() )
      echo CHtml::tag('div', array('id' => $container), $this->getContent());


    $json = json_encode($this->widgetOptions);
    $json = str_replace('[]', '{}', $json);
    $json = strtr($json, ['"%ready%"' => 'function(comment){$(".mc-form-prod").wrap($("<noindex />"))}']);
    Yii::app()->clientScript->registerScript('CackleScript#'.$this->getContainer(), "cackle_widget.push(".$json.");", CClientScript::POS_BEGIN);
  }

  public function getChannel()
  {
    if( is_string($this->channel) )
      return $this->channel;

    if( $this->channel instanceof CActiveRecord )
      return Utils::toSnakeCase(get_class($this->channel)).'-'.$this->channel->primaryKey;

    return null;
  }

  /**
   * @link http://admin.cackle.me/help/widget-api
   * @return array
   */
  abstract protected function getWidgetOptions();

  protected function getContainer()
  {
    if( $this->container == null )
    {
      $name = strtr(get_class($this), ['Cackle' => '', 'Widget' => '']);
      $this->container = 'mc-'.strtolower($name).'-'.self::$innerCounter++ ;
    }
    return $this->container;
  }

  protected function registerCommonScript()
  {
    Yii::app()->clientScript->registerScript('CackleCommonBeginScript', "cackle_widget = window.cackle_widget || [];", CClientScript::POS_BEGIN);

    Yii::app()->clientScript->registerScript('CackleCommonEndScript', "
    (function() {
      var mc = document.createElement('script');
      mc.type = 'text/javascript';
      mc.async = true;
      mc.src = ('https:' == document.location.protocol ? 'https' : 'http') + '://cackle.me/widget.js';
      var s = document.getElementsByTagName('script')[0];
      s.parentNode.insertBefore(mc, s.nextSibling);
    })();", CClientScript::POS_READY);

  }

  protected function getContent()
  {
    return '';
  }

  /**
   * @param CackleReview|CackleComment $data
   *
   * @return string
   */
  protected function getAuthor($data)
  {
    return strtr($this->getTemplate('review_author'), array(
      '{name}' => $data->author,
      '{avatar}' => !empty($data->avatar) ? strtr($this->getTemplate('review_avatar'), array('{image}' => $data->avatar)) : ''
    ));
  }

  /**
   * @param CackleReview|CackleComment $data
   *
   * @return string
   */
  protected function getDate($data)
  {
    if( $data->date == '0000-00-00 00:00:00' )
      return '';

    $normalDate = DateTime::createFromFormat('Y-m-d H:i:s', $data->date)->format('d.m.Y');

    return strtr($this->getTemplate('date'), array('{normalDate}' => $normalDate, '{dateRaw}' => $data->date));
  }

  /**
   * @param $name
   * @return string
   */
  protected function getTemplate($name)
  {
    return Yii::app()->controller->renderPartial('ext.cackle.views.'.$name, null, true);
  }
}