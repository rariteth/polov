<?php
/**
 * @author Sergey Glagolev <glagolev@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.widgets
 *
 * GCaptcha V2 - invisible
 * получение ключа https://www.google.com/recaptcha/admin#list
 */
class GCaptchaWidgetV2Unvis extends GCaptchaWidget
{
  protected function registerScript()
  {
    Yii::app()->clientScript->registerScript("reCaptchaScriptLoad".__CLASS__, "
      var site_key = '".GCaptcha::getSiteKey()."';
      var captchaFieldName = '".GCaptchaWidget::$captchaFieldName."';
      var reToken = '';
    
      function reCaptchaScriptLoad() {
        var head = document.getElementsByTagName('head')[0];
        var script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = 'https://www.google.com/recaptcha/api.js?render=explicit';
        head.appendChild(script);
      };
      
      document.addEventListener('DOMContentLoaded', function() {
      
        setTimeout(function() {
          reCaptchaScriptLoad();
        }, 500);
        
        $('body').on('mouseover', '.form', function(e){
          var captcha = $(this).find('.g-recaptcha');
          if(captcha.length && !captcha.hasClass('loaded')){
            grecaptcha.render(captcha.attr('id'),{'size': 'invisible', 'callback': preCaptchaSubmit, 'sitekey': site_key});
            captcha.addClass('loaded');
          }
       });
       
       var preCaptchaSubmit = function(token){
         reToken = token;
       };
       
       window.setGrecaptcha = function (data) {
          data.delete(captchaFieldName);
       
          return new Promise(function(resolve, reject) {
           grecaptcha.ready(function() {

              grecaptcha.execute();
    
              let maxCountGet = 20; //максимум запросов на попытку считывания  токена
              const intervalId = setInterval(() => {
                if(reToken != '' || --maxCountGet < 1) {
                  if(reToken != ''){
                    data.append(captchaFieldName, reToken);
                    reToken = '';
                  };
                  clearInterval(intervalId);
                  resolve();
                }
              }, 100);
     
            });
          });
       };
       
      });
    ", CClientScript::POS_END);
  }

}
