<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateYandexOfferNoUtmCommand extends CreateYandexOfferCommand
{
  public function getUrl($params = [])
  {
    $params = ['partition' => $this->assignments['partition_url'], 'url' => $this->get('url')];
    $url = Yii::app()->createAbsoluteUrl('product/one', $params);
    return XmlHelper::htmlentities($url);
  }
}