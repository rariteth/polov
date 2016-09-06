<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 * Пример содания сообщений:
 * Yii::app()->user->setFlash(FlashMessageWidget::SUCCESS, $message);
 * Пример поключентя виджета:
 * $this->widget('FlashMessageWidget')
 */
/**
 * Class FlashMessageWidget
 */
class FlashMessageWidget extends CWidget
{
  const SUCCESS = 'success';

  const WARNING = 'warning';

  const ERROR = 'error';

  public $template = '<div class="flash">{messages}</div>';

  public function run()
  {
    if( !($messages = Yii::app()->user->getFlashes()) )
      return;

    $messagesData = '';
    foreach($messages as $key => $message)
      $messagesData .= $this->renderMessage($key, $message);

    echo ViewHelper::replace($this->template, ['messages' => $messagesData], true);
    $this->registerScripts();
    $this->registerCss();
  }

  protected function renderMessage($key, $message)
  {
    return ViewHelper::replace('<div class="flash-message-block"><div class="message {key}-message"><a class="flash-message-close">×</a>{message}</div></div>', [
      'key' => $key,
      'message' => $message,
    ]);
  }

  protected function registerScripts()
  {
    $showScript = '$(".flash").slideDown("slow", function() {
      $(".flash").animate({opacity: 1.0}, 5000).fadeOut("slow");
    });';
    Yii::app()->clientScript->registerScript(__CLASS__.'#showMessageScript', $showScript, CClientScript::POS_READY);

    $closeScript = '$(".flash .flash-message-close").on("click", function(e) {
      e.preventDefault();
      $(this).parents(".flash-message-block").fadeOut("slow");
    });';
    Yii::app()->clientScript->registerScript(__CLASS__.'#closeMessageScript', $closeScript, CClientScript::POS_READY);
  }

  protected function registerCss()
  {
    Yii::app()->clientScript->registerCss(__CLASS__.'#css', '
     /* alert messages */
        .flash {
          font-weight: bold;
          position: fixed;
          left: 20px;
          top: 37px;
          width: 294px;
          z-index: 10000;
        }

        .success-message {
          background-color: #DFF0D8;
          border-color: #D6E9C6;
          color: #468847;
        }

        .warning-message {
          background-color: #dcf1ff;
          border-color: #c8ecff;
          color: #2d6cb9;
        }

        .error-message {
          background-color: #F2DEDE;
          border-color: #EED3D7;
          color: #B94A48;
        }

        .flash-message-block {
          margin-bottom: 10px;
        }

        .flash-message-block .message {
          padding: 14px 20px;
        }

        .flash-message-close {
          cursor: ponter;
          float: right;
          line-height: 20px;
          position: relative;
          right:-10px;
          color: red;
          cursor: pointer;
          top: -2px;
        }

        .flash-message-close:hover {
          text-decoration: none;
        }
      }
      /* end of alert messages */');
  }
}