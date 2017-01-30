<?php

/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */

use argilla\ext\delivery\domain\City;
use argilla\ext\delivery\domain\Package;

class DeliveryController extends FController
{
  public function filters()
  {
    return [
      'ajaxOnly + calc, basket',
    ];
  }

  public function actionCalc()
  {
    $productId = Yii::app()->request->getParam('productId');
    $product = Product::model()->findByPk($productId);
    if( !$product )
      throw new CHttpException(404);

    $from = City::create(null, 'Москва');
    $to = City::create(null, Yii::app()->location->getName());
    $pack = $this->createPackageFromProduct($product);
    $request = \argilla\ext\delivery\domain\DeliveryRequest::create($from, $to, [$pack]);

    $client = new \argilla\ext\delivery\clients\DpdClient('1001027795', '182A17BD6FC5557D1FCA30FA1D56593EB21AEF88', true);
    $dpdResponse = new \argilla\ext\delivery\domain\DeliveryResponse();
    $dpd = new \argilla\ext\delivery\providers\DpdProvider($client);
    $response = $dpd->calc($request, $dpdResponse);
    $deliveryServices = [];
    if( !$response->hasErrors() )
    {
      $deliveryServices[] = \argilla\ext\delivery\domain\DeliveryService::create('DPD', $dpdResponse->get('dpd.tariffs'), '/i/delivery-company-3.png');
    }

    $this->renderPartial('services', ['deliveryServices' => $deliveryServices]);
  }

  public function actionBasket()
  {
    $basket = $this->basket;

    if( $basket->isEmpty() )
      throw new CHttpException(404);

    $from = City::create(null, 'Москва');
    $to = City::create(null, Yii::app()->location->getName());
    $packageCollection = [];
    foreach($this->basket->collection->getIterator() as $item)
    {
      $packageCollection[] = $item instanceof ProductOffer ? $this->createPackageFromOffer($item) : $this->createPackageFromProduct($item);
    }

    $request = \argilla\ext\delivery\domain\DeliveryRequest::create($from, $to, $packageCollection);

    $client = new \argilla\ext\delivery\clients\DpdClient('1001027795', '182A17BD6FC5557D1FCA30FA1D56593EB21AEF88', true);
    $dpdResponse = new \argilla\ext\delivery\domain\DeliveryResponse();
    $dpd = new \argilla\ext\delivery\providers\DpdProvider($client);
    $response = $dpd->calc($request, $dpdResponse);
    $deliveryServices = [];
    if( !$response->hasErrors() )
    {
      $deliveryServices[] = \argilla\ext\delivery\domain\DeliveryService::create('DPD', $dpdResponse->get('dpd.tariffs'), '/i/delivery-company-3.png');
    }

    $this->renderPartial('services', ['deliveryServices' => $deliveryServices]);
  }

  protected function createPackageFromOffer(ProductOffer $offer)
  {
    $product = $offer->product;
    $package = new Package();
    $package->setWeight($this->getParam($product, 'weight'));
    $package->setVolume(1);

    return $package;
  }

  protected function createPackageFromProduct(Product $product)
  {
    $package = new Package();
    $package->setWeight($this->getParam($product, 'weight'));
    $package->setVolume(1);

    return $package;
  }

  protected function getParam(Product $product, $key)
  {
    $params = $product->getParametersByKeys([$key]);
    $params = array_filter($params, function ($parameter)
    {
      return empty($parameter->value) == false;
    });

    return empty($params) ? false : reset($params)->value;
  }

  protected function getTestServices()
  {
    $tarif1 = \argilla\ext\delivery\domain\Tariff::createFromArray([
      'name' => 'DPD 1111',
      'minCost' => 1306,
      'maxCost' => 1001,
      'minDate' => (new DateTime())->modify('+1 day'),
      'maxDate' => (new DateTime())->modify('+3 day'),
    ]);

    $tarif2 = \argilla\ext\delivery\domain\Tariff::createFromArray([
      'name' => 'DPD 2222',
      'minCost' => 2001,
      'maxCost' => 2001,
      'minDate' => (new DateTime())->modify('+2 day'),
      'maxDate' => (new DateTime())->modify('+2 day'),
    ]);

    $tarif3 = \argilla\ext\delivery\domain\Tariff::createFromArray([
      'name' => 'DPD 3333',
      'minCost' => 3001,
      'maxCost' => 3001,
      'minDate' => (new DateTime())->modify('+3 day'),
      'maxDate' => (new DateTime())->modify('+3 day'),
    ]);

    $tarif4 = \argilla\ext\delivery\domain\Tariff::createFromArray([
      'name' => 'DPD 4444',
      'minCost' => 4001,
      'maxCost' => 4001,
      'minDate' => (new DateTime())->modify('+4 day'),
      'maxDate' => (new DateTime())->modify('+4 day'),
    ]);

    $tarif5 = \argilla\ext\delivery\domain\Tariff::createFromArray([
      'name' => 'DPD 5555',
      'minCost' => 5001,
      'maxCost' => 5001,
      'minDate' => (new DateTime())->modify('+5 day'),
      'maxDate' => (new DateTime())->modify('+5 day'),
    ]);

    $service = \argilla\ext\delivery\domain\DeliveryService::create('DPD', null, '/i/delivery-company-3.png');
    $service->addTariff($tarif1);
    $service->addTariff($tarif2);
    $service->addTariff($tarif3);
    $service->addTariff($tarif4);
    $service->addTariff($tarif5);

    return $service;
  }
}
