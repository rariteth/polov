<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2014 Shogo
 * @license http://argilla.ru/LICENSE
 * @package frontend.controllers.behaviors
 */
class FormBehavior extends CBehavior
{
  /**
   * Генерация текстового письма для 1С
   */
  public function createXlsFor1C($modelForm, $typeMail = '')
  {
    if( !$modelTo = Settings::model()->findByPk(2) )
      return;
    
    $TXT = [];
    $TXT[] = "[TYPE]:{$typeMail}";
    $TXT[] = !empty($modelForm->name) ? "[NAME]:$modelForm->name" : null;
    $TXT[] = !empty($modelForm->email) ? "[EMAIL]:$modelForm->email" : null;
    $TXT[] = !empty($modelForm->phone) ? "[PHONE]:$modelForm->phone" : null;
    $TXT[] = "[DATE]:".date('YmdHis', time());
    $TXT[] = "[TOPIC]:";
    $TXT[] = "[BODY]:".$modelForm->getBody1C();
    $TXT[] = "[ROISTAT_ID]:2746582495";
    $TXT[] = "[CHANNEL]:Сайт";
    $TXT[] = "[SOURCE]:Polov.ru";
    
    $TXT = implode('<br />', array_filter($TXT));
    
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=utf-8';
    $headers[] = 'From: polov.ru <noreply@polov.ru>';
    
    $headers = implode("\r\n", array_filter($headers));
    
    mail($modelTo->value, 'Текстовая информация о заказе услуги #'.$modelForm->id, $TXT, $headers);
  }
  
}