<?php
/**
 * @author Alexey Tatarinov <tatarinov@shogo.ru>
 * @link https://github.com/shogodev/argilla/
 * @copyright Copyright &copy; 2003-2016 Shogo
 * @license http://argilla.ru/LICENSE
 */
namespace argilla\ext\catalogExchange\data;

use Yii, Utils;

Yii::import('frontend.share.helpers.Utils');

class UrlMap
{
  protected $urls;

  public function buildUrlMap($data)
  {
    foreach($data as $datum)
    {
      if( is_array($datum) )
        $this->addUrl($datum['url']);
      else
        $this->addUrl($datum->url);
    }
  }

  public function generateUrlByName($name)
  {
    $url = Utils::translite($name, true);

    $uniqueUrl = $this->createUnique($url);
    $this->addUrl($uniqueUrl);

    return $uniqueUrl;
  }

  protected function createUnique($url)
  {
    $uniqueUrl = $url;

    $st = 1;
    while( $this->isExists($uniqueUrl) )
    {
      $uniqueUrl = $url.'_'.$st++;
    }

    return $uniqueUrl;
  }

  protected function addUrl($url)
  {
    $this->urls[$url] = $url;
  }

  protected function isExists($url)
  {
    return isset($this->urls[$url]);
  }
}