<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2017 Shogo
 * @license http://argilla.ru/LICENSE
 */
Yii::import('frontend.share.helpers.Utils');
Yii::import('frontend.share.components.dao.DaoCommon');

class HeatUpCacheCommand extends LoggingCommand
{
  public function actionIndex($host = '')
  {
    Utils::longLife(90);

    foreach($this->getUrlList() as $url)
    {
      $this->getPage($this->getHost($host), $url);
    }
  }

  private function getPage($host, $url)
  {
    $fullUrl = $host.$url.'?heatUp=true';
    $begin = microtime(true);
    $code = $this->getResponseCode($fullUrl);
    $time = microtime(true) - $begin;

    $this->logger->log($fullUrl.' '.$code.' - '.sprintf("%01.2f с.", $time));
  }

  protected function getUrlList()
  {
    $dao = new DaoCommon('{{cache_url}}');

    return CHtml::listData($dao->getAll(), 'id', 'url');
  }

  protected function getHost($host)
  {
    return $host === 'dev' ? 'http://kupimvamvino-tatarinov.dev.shogo.ru' : 'https://kupimvamvino.ru';
  }

  protected function getResponseCode($url)
  {
    $content = file_get_contents($url);

    return $http_response_header[0];
  }
}