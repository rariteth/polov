<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use Wikimart\MerchantAPIClient\Client;
use argilla\ext\order\repository\OrderCommandRepository;
use argilla\ext\order\mapper\OrderDataMapper;

class WikimartController extends FController
{
  /** @var  \Wikimart */
  private $wikimart;

  public function init()
  {
    $client = new Client('http://merchant.wikimart.ru', '14296951255523', 'lHd5tm0Wnlq6WcvujMF2qg', Client::DATA_JSON);
    $repository = new OrderCommandRepository(new OrderDataMapper());
    $this->wikimart = new Wikimart($client, $repository);
  }

  public function actionIndex()
  {
    $orderId = (int) Yii::app()->request->getParam('orderId');

    if (!$orderId) {
      throw new Exception('Order id is empty');
    }

    switch (Yii::app()->request->getParam('eventType', 'orderCreated'))
    {
      case 'orderCanceled':
        $this->wikimart->cancelOrderByWikimartOrderid($orderId);
        break;
      case 'orderCreated':
        $this->wikimart->createOrderByWikimartOrderid($orderId);
        break;
    }
  }
}