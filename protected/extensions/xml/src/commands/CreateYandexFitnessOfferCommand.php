<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
class CreateYandexFitnessOfferCommand extends CreateYandexOfferCommand
{
  public function getUrl($params = [])
  {
    $params = array_merge(['partition' => $this->assignments['partition_url'], 'url' => $this->get('url')]);
    $url = Yii::app()->createAbsoluteUrl('product/one', $params);
    return XmlHelper::htmlentities($url);
  }
}