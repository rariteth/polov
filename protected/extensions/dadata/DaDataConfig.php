<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2018 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\dadata;

class DaDataConfig
{
  private $token = 'f73d9d7d719e8b68eb4d5cfbba90988bb1978ba2';// 'f4dbb0ed5d42b725e3d38c0921067486c6ae7d5f';


  public function getToken()
  {
    return $this->token;
  }
  
  public function getHost()
  {
    return \Yii::app()->request->hostInfo;
  }
}