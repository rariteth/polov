<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 *
 * Пример подключения
 * $this->widget('AjaxPopupWidget', [
 *   'id' => 'giftPopup',
 *   'ajaxData' => ['action' => 'giftPopup'],
 *   'selectorClass' => 'js-popup-gift-link',
 *   'text' => '+ подарок',
 *   'ajaxUrl' => $data->getUrl(),
 *   'ajaxBlockOptions' => ['class' => 'gift-popup popup'],
 * ]);
 */
/**
 * Class AjaxPopupWidget
 * Виджет подгружет содежимое попапа по ajax и показывает его
 * После показа попапа гнерируется событие afterShowAjaxPopup на body, в параметрах призодит element попапа
 */
class AjaxPopupWidget extends AbstractAjaxWidget
{
  public $template = '{button}';

  public $ajaxBlockClass = 'js-dynamic-popup';

  protected function renderAjaxBlock()
  {
    $htmlOptions = Arr::mergeElement($this->ajaxBlockOptions, ['class' => $this->ajaxBlockClass]);

    return CHtml::tag($this->ajaxBlockTag, $htmlOptions, $this->ajaxBlockContent);
  }

  protected function renderScript()
  {
    parent::renderScript();

    Yii::app()->clientScript->registerScript(__CLASS__."#".$this->id.'event', "
      $('body').on('argillaAjaxResponse', function(e, element, data) {
        if( !element.hasClass('{$this->selectorClass}') )
          return;

        if( !element.next().hasClass('{$this->ajaxBlockClass}') )
          element.after('{$this->renderAjaxBlock()}');

        var content = $('{$this->renderAjaxBlock()}').append(data);
        element.next('.{$this->ajaxBlockClass}').replaceWith(content);
        element.next('.{$this->ajaxBlockClass}').show();

        $('body').trigger('afterShowAjaxPopup', [element.next('.{$this->ajaxBlockClass}')]);
      });

    ", SClientScript::POS_READY);
  }
}