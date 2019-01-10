<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
class Response extends CApplicationComponent
{
  public function json(ResponseData $responseData, $end = true)
  {
    header('Content-Type: application/json');
    echo $responseData->getJson();

    if( $end )
      Yii::app()->end();
  }

  public function html(ResponseData $responseData, $end = true)
  {
    echo 'не готово, что же такого';
    //echo $responseData->getJson();

    if( $end )
      Yii::app()->end();
  }
}