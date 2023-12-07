<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 * GCaptcha V3
 * получение ключа https://www.google.com/recaptcha/admin#list
 */
class GCaptchaWidgetV3 extends GCaptchaWidget
{
  protected function registerScript()
  {
    Yii::app()->clientScript->registerScript("reCaptchaScriptLoad".__CLASS__, "
      var siteКey = '".GCaptcha::getSiteKey()."';
      var captchaFieldName = '".GCaptchaWidget::$captchaFieldName."';
      
      function reCaptchaScriptLoad() {
        var head = document.getElementsByTagName('head')[0];
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = 'https://www.google.com/recaptcha/api.js?render='+siteКey;
        head.appendChild(script);
      };
      
      document.addEventListener('DOMContentLoaded', function() {
 
       //подключаем js google в HEADER
        setTimeout(function() {
          reCaptchaScriptLoad();
        }, 500);
       
        window.setGrecaptcha = function (data) {
          data.delete(captchaFieldName);
        
          return new Promise(function(resolve, reject) {
           grecaptcha.ready(function() {
              grecaptcha.execute(siteКey, {action: 'submit'}).then(function(token) {
                data.append(captchaFieldName, token);
                resolve();
              });
            });
          });
        };
        
      });
      
    ", CClientScript::POS_END);
  }
  
}
